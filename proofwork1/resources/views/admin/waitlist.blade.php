<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ProofWork — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500&family=Geist:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{background:#0c0c0e;color:#f2f0eb;font-family:'Geist',sans-serif;font-size:.88rem;line-height:1.6}
a{color:inherit;text-decoration:none}
.topbar{display:flex;align-items:center;justify-content:space-between;padding:1rem 2rem;border-bottom:1px solid #242428;background:rgba(12,12,14,.9);position:sticky;top:0;z-index:10;backdrop-filter:blur(12px)}
.topbar-logo{font-size:1rem;font-weight:600;letter-spacing:-.02em}
.topbar-logo span{color:#e8a325}
.topbar-actions{display:flex;gap:.75rem;align-items:center}
.btn-sm{padding:.4rem .9rem;font-family:'Geist',sans-serif;font-size:.75rem;font-weight:500;border-radius:4px;cursor:pointer;transition:opacity .15s;border:1px solid #2e2e34;background:transparent;color:#a09e9a}
.btn-sm:hover{color:#f2f0eb;border-color:#a09e9a}
.btn-amber{background:#e8a325!important;color:#000!important;border-color:transparent!important;font-weight:600!important}
.btn-amber:hover{opacity:.88!important}
.container{max-width:1200px;margin:0 auto;padding:2rem}
.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:#242428;border:1px solid #242428;border-radius:8px;overflow:hidden;margin-bottom:2rem}
.stat-box{background:#131316;padding:1.5rem}
.stat-box .label{font-family:'Geist Mono',monospace;font-size:.6rem;color:#5a5855;letter-spacing:.1em;text-transform:uppercase;margin-bottom:.4rem}
.stat-box .value{font-size:2rem;font-weight:600;letter-spacing:-.04em;color:#f2f0eb}
.stat-box .value.amber{color:#e8a325}
.table-wrap{background:#131316;border:1px solid #242428;border-radius:8px;overflow:hidden}
.table-header{display:flex;align-items:center;justify-content:space-between;padding:1rem 1.5rem;border-bottom:1px solid #242428}
.table-title{font-size:.85rem;font-weight:600}
table{width:100%;border-collapse:collapse}
thead th{font-family:'Geist Mono',monospace;font-size:.6rem;color:#5a5855;letter-spacing:.1em;text-transform:uppercase;padding:.8rem 1.5rem;text-align:left;border-bottom:1px solid #242428;background:#18181c}
tbody tr{border-bottom:1px solid #1e1e22;transition:background .15s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:rgba(255,255,255,.02)}
tbody td{padding:.9rem 1.5rem;font-size:.8rem;color:#a09e9a;font-family:'Geist Mono',monospace}
tbody td.email{color:#f2f0eb;font-weight:500}
.plan-badge{display:inline-block;padding:.15rem .5rem;border-radius:3px;font-size:.6rem;letter-spacing:.08em;text-transform:uppercase;font-weight:500}
.plan-badge.pro{background:rgba(232,163,37,.12);color:#e8a325;border:1px solid rgba(232,163,37,.2)}
.plan-badge.free{background:rgba(255,255,255,.05);color:#5a5855;border:1px solid #2e2e34}
.plan-badge.agency{background:rgba(74,158,255,.1);color:#4a9eff;border:1px solid rgba(74,158,255,.2)}
.pagination{padding:1rem 1.5rem;display:flex;gap:.5rem;align-items:center;border-top:1px solid #242428}
.pagination a,.pagination span{font-family:'Geist Mono',monospace;font-size:.7rem;padding:.3rem .6rem;border-radius:3px;border:1px solid #242428}
.pagination a{color:#a09e9a;transition:color .15s}.pagination a:hover{color:#f2f0eb;border-color:#a09e9a}
.pagination span.active{background:#e8a325;color:#000;border-color:transparent}
</style>
</head>
<body>

<div class="topbar">
  <div class="topbar-logo">Proof<span>Work</span> <small style="font-size:.65rem;color:#5a5855;font-weight:400">admin</small></div>
  <div class="topbar-actions">
    <a href="{{ route('admin.export') }}" class="btn-sm btn-amber">Export CSV</a>
    <form action="{{ route('admin.logout') }}" method="POST" style="display:inline">
      @csrf
      <button type="submit" class="btn-sm">Logout</button>
    </form>
    <a href="{{ route('home') }}" class="btn-sm">← Landing</a>
  </div>
</div>

<div class="container">

  <!-- Stats -->
  <div class="stats-row">
    <div class="stat-box">
      <div class="label">Total waitlist</div>
      <div class="value amber">{{ number_format($total) }}</div>
    </div>
    <div class="stat-box">
      <div class="label">Signups today</div>
      <div class="value">{{ $todayCount }}</div>
    </div>
    <div class="stat-box">
      <div class="label">Pro interest</div>
      <div class="value">{{ $byPlan['pro'] ?? 0 }}</div>
    </div>
    <div class="stat-box">
      <div class="label">Agency interest</div>
      <div class="value">{{ $byPlan['agency'] ?? 0 }}</div>
    </div>
  </div>

  <!-- Table -->
  <div class="table-wrap">
    <div class="table-header">
      <div class="table-title">Waitlist entries</div>
      <span style="font-family:'Geist Mono',monospace;font-size:.65rem;color:#5a5855">{{ $entries->total() }} total</span>
    </div>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Email</th>
          <th>Name</th>
          <th>Plan</th>
          <th>Source</th>
          <th>Signed up</th>
        </tr>
      </thead>
      <tbody>
        @forelse($entries as $entry)
        <tr>
          <td>{{ $entry->id }}</td>
          <td class="email">{{ $entry->email }}</td>
          <td>{{ $entry->name ?? '—' }}</td>
          <td><span class="plan-badge {{ $entry->plan_interest }}">{{ $entry->plan_interest }}</span></td>
          <td>{{ $entry->source ?? 'direct' }}</td>
          <td>{{ $entry->created_at->format('d M Y H:i') }}</td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:2rem;color:#5a5855">No signups yet.</td></tr>
        @endforelse
      </tbody>
    </table>
    @if($entries->hasPages())
    <div class="pagination">
      {!! $entries->links() !!}
    </div>
    @endif
  </div>

</div>
</body>
</html>
