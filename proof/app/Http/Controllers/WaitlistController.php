<?php

namespace App\Http\Controllers;

use App\Mail\WaitlistConfirmationMail;
use App\Mail\WaitlistAdminNotificationMail;
use App\Models\WaitlistEntry;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class WaitlistController extends Controller
{
    public function __construct(protected TelegramService $telegram) {}

    // ── Landing page
    public function index()
    {
        $count = WaitlistEntry::count() + 214; // seed offset
        return view('landing', compact('count'));
    }

    // ── Store signup
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email'         => ['required', 'email', 'max:255'],
            'name'          => ['nullable', 'string', 'max:120'],
            'plan_interest' => ['nullable', 'in:free,pro,agency'],
        ]);

        // Duplicate check
        if (WaitlistEntry::where('email', $validated['email'])->exists()) {
            return response()->json([
                'status'  => 'already_exists',
                'message' => "You're already on the list!",
            ], 200);
        }

        $entry = WaitlistEntry::create([
            'email'         => $validated['email'],
            'name'          => $validated['name'] ?? null,
            'plan_interest' => $validated['plan_interest'] ?? 'pro',
            'source'        => $request->input('utm_source') ?? parse_url($request->headers->get('referer'), PHP_URL_HOST),
            'ip_address'    => $request->ip(),
            'user_agent'    => substr($request->userAgent() ?? '', 0, 512),
        ]);

        $total = WaitlistEntry::count() + 214;

        // ── 1. Confirmation email to the user
        try {
            Mail::to($entry->email)->send(new WaitlistConfirmationMail($entry));
        } catch (\Throwable $e) {
            Log::error('Confirmation email failed: ' . $e->getMessage());
        }

        // ── 2. Admin notification email
        try {
            $adminEmail = config('proofwork.admin_email');
            if ($adminEmail) {
                Mail::to($adminEmail)->send(new WaitlistAdminNotificationMail($entry, $total));
            }
        } catch (\Throwable $e) {
            Log::error('Admin email failed: ' . $e->getMessage());
        }

        // ── 3. Telegram notification
        try {
            $this->telegram->notifyNewSignup($entry, $total);
        } catch (\Throwable $e) {
            Log::error('Telegram notification failed: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => "You're on the list! Check your inbox.",
            'count'   => $total,
        ], 201);
    }

    // ── Admin dashboard (simple, password-protected via middleware)
    public function admin()
    {
        $entries = WaitlistEntry::orderByDesc('created_at')->paginate(50);
        $total   = WaitlistEntry::count() + 214;
        $byPlan  = WaitlistEntry::selectRaw('plan_interest, count(*) as cnt')
                       ->groupBy('plan_interest')
                       ->pluck('cnt', 'plan_interest');
        $todayCount = WaitlistEntry::whereDate('created_at', today())->count();

        return view('admin.waitlist', compact('entries', 'total', 'byPlan', 'todayCount'));
    }

    // ── Export CSV
    public function export()
    {
        $entries = WaitlistEntry::orderByDesc('created_at')->get();
        $csv = "id,email,name,plan_interest,source,ip_address,signed_up_at\n";
        foreach ($entries as $e) {
            $csv .= implode(',', [
                $e->id,
                $e->email,
                '"' . str_replace('"', '""', $e->name ?? '') . '"',
                $e->plan_interest,
                $e->source ?? '',
                $e->ip_address ?? '',
                $e->created_at->toIso8601String(),
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="proofwork-waitlist-' . now()->format('Y-m-d') . '.csv"',
        ]);
    }
}
