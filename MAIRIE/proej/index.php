<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ServiLocal — Services de Proximité</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --forest: #1C3D2E;
  --sage: #3A6B4A;
  --mint: #7EB89A;
  --lime: #B5D99C;
  --cream: #F7F4EF;
  --warm: #FFFBF5;
  --amber: #E8A838;
  --coral: #E05C3A;
  --sand: #D4C5A9;
  --text: #1A1A1A;
  --muted: #6B6860;
  --border: #E2DDD4;
  --shadow: 0 4px 24px rgba(28,61,46,0.10);
  --shadow-lg: 0 12px 48px rgba(28,61,46,0.15);
  --radius: 16px;
  --radius-sm: 10px;
}

*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

html { scroll-behavior: smooth; }

body {
  font-family: 'Outfit', sans-serif;
  background: var(--cream);
  color: var(--text);
  line-height: 1.6;
  overflow-x: hidden;
}

/* ===== SCROLLBAR ===== */
::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: var(--cream); }
::-webkit-scrollbar-thumb { background: var(--mint); border-radius: 3px; }

/* ===== HEADER ===== */
header {
  background: var(--warm);
  border-bottom: 1px solid var(--border);
  position: sticky; top: 0; z-index: 900;
  backdrop-filter: blur(10px);
}
nav {
  max-width: 1280px; margin: 0 auto;
  padding: 1rem 2rem;
  display: flex; align-items: center; justify-content: space-between;
}
.logo {
  font-family: 'Playfair Display', serif;
  font-size: 1.75rem; font-weight: 900;
  color: var(--forest);
  display: flex; align-items: center; gap: 0.4rem;
  text-decoration: none;
}
.logo-dot { color: var(--amber); }
.nav-links { display: flex; align-items: center; gap: 0.5rem; list-style: none; }
.nav-links a {
  text-decoration: none; color: var(--muted);
  font-weight: 500; padding: 0.5rem 1rem;
  border-radius: var(--radius-sm);
  transition: all 0.2s;
}
.nav-links a:hover { background: var(--cream); color: var(--forest); }
.nav-links .active { color: var(--forest); font-weight: 600; }
.btn-nav {
  background: var(--forest); color: white !important;
  padding: 0.55rem 1.4rem !important; border-radius: 50px !important;
  font-weight: 600 !important; transition: all 0.2s !important;
  box-shadow: 0 2px 8px rgba(28,61,46,0.25) !important;
}
.btn-nav:hover { background: var(--sage) !important; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(28,61,46,0.3) !important; }
.burger { display: none; background: none; border: none; cursor: pointer; padding: 0.5rem; }

/* ===== HERO ===== */
.hero {
  max-width: 1280px; margin: 0 auto;
  padding: 5rem 2rem 4rem;
  display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;
}
.hero-badge {
  display: inline-flex; align-items: center; gap: 0.5rem;
  background: rgba(181,217,156,0.3); border: 1px solid var(--lime);
  color: var(--forest); font-size: 0.8rem; font-weight: 600;
  padding: 0.35rem 0.9rem; border-radius: 50px; margin-bottom: 1.5rem;
  letter-spacing: 0.05em; text-transform: uppercase;
}
.hero h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2.5rem, 4vw, 4rem); font-weight: 900;
  color: var(--forest); line-height: 1.05; margin-bottom: 1.5rem;
}
.hero h1 em { color: var(--amber); font-style: italic; }
.hero p { font-size: 1.15rem; color: var(--muted); margin-bottom: 2rem; max-width: 460px; line-height: 1.7; }
.hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; }
.btn-primary {
  background: var(--forest); color: white; border: none;
  padding: 0.85rem 2rem; border-radius: 50px;
  font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 600;
  cursor: pointer; transition: all 0.25s;
  box-shadow: 0 4px 16px rgba(28,61,46,0.3);
  display: inline-flex; align-items: center; gap: 0.5rem;
}
.btn-primary:hover { background: var(--sage); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(28,61,46,0.35); }
.btn-outline {
  background: transparent; color: var(--forest);
  border: 2px solid var(--forest); padding: 0.85rem 2rem;
  border-radius: 50px; font-family: 'Outfit', sans-serif;
  font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.25s;
  display: inline-flex; align-items: center; gap: 0.5rem;
}
.btn-outline:hover { background: var(--forest); color: white; transform: translateY(-2px); }
.hero-stats {
  display: flex; gap: 2rem; margin-top: 2.5rem;
  padding-top: 2rem; border-top: 1px solid var(--border);
}
.stat { text-align: center; }
.stat-num { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; color: var(--forest); display: block; }
.stat-label { font-size: 0.8rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; }

.hero-visual {
  position: relative; height: 420px;
}
.hero-card-float {
  background: white; border-radius: var(--radius); padding: 1.25rem 1.5rem;
  box-shadow: var(--shadow-lg); position: absolute;
  animation: float 4s ease-in-out infinite;
}
.hero-card-float:nth-child(2) { animation-delay: 1.5s; }
.hero-card-float:nth-child(3) { animation-delay: 0.8s; }
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
.hc1 { top: 30px; left: 20px; width: 200px; }
.hc2 { top: 150px; right: 10px; width: 220px; }
.hc3 { bottom: 30px; left: 60px; width: 190px; }
.hc-avatar { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.1rem; margin-bottom: 0.6rem; }
.hc-name { font-weight: 700; font-size: 0.95rem; }
.hc-cat { font-size: 0.75rem; color: var(--sage); font-weight: 600; text-transform: uppercase; }
.hc-stars { color: var(--amber); font-size: 0.85rem; margin-top: 0.3rem; }
.hero-bg-blob {
  position: absolute; top: -20px; right: -30px;
  width: 360px; height: 360px;
  background: radial-gradient(circle at 60% 40%, var(--lime) 0%, rgba(181,217,156,0.3) 60%, transparent 80%);
  border-radius: 60% 40% 70% 30% / 50% 60% 40% 50%;
  z-index: -1; animation: morphBlob 8s ease-in-out infinite;
}
@keyframes morphBlob {
  0%, 100% { border-radius: 60% 40% 70% 30% / 50% 60% 40% 50%; }
  33% { border-radius: 40% 60% 30% 70% / 60% 40% 50% 50%; }
  66% { border-radius: 70% 30% 50% 50% / 30% 70% 60% 40%; }
}

/* ===== SEARCH SECTION ===== */
.search-wrap {
  max-width: 900px; margin: 0 auto 4rem;
  background: white; border-radius: var(--radius);
  box-shadow: var(--shadow-lg); padding: 2rem;
  border: 1px solid var(--border);
}
.search-title { font-size: 0.85rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 1rem; }
.search-bar {
  display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 0.75rem;
}
.search-input-wrap { position: relative; }
.search-input-wrap .icon {
  position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%);
  color: var(--muted); font-size: 1rem; pointer-events: none;
}
input, select {
  width: 100%; padding: 0.85rem 0.9rem 0.85rem 2.5rem;
  border: 1.5px solid var(--border); border-radius: var(--radius-sm);
  font-family: 'Outfit', sans-serif; font-size: 0.95rem;
  background: var(--cream); color: var(--text); transition: all 0.2s;
  appearance: none;
}
input:focus, select:focus { outline: none; border-color: var(--sage); background: white; box-shadow: 0 0 0 3px rgba(58,107,74,0.1); }
.search-btn {
  background: var(--forest); color: white; border: none;
  padding: 0.85rem 1.8rem; border-radius: var(--radius-sm);
  font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1rem;
  cursor: pointer; transition: all 0.2s; white-space: nowrap;
  display: flex; align-items: center; gap: 0.5rem;
}
.search-btn:hover { background: var(--sage); transform: translateY(-1px); }
.search-filters { display: flex; gap: 0.6rem; flex-wrap: wrap; margin-top: 1rem; }
.filter-tag {
  padding: 0.35rem 0.9rem; border-radius: 50px; font-size: 0.82rem; font-weight: 600;
  border: 1.5px solid var(--border); background: white; color: var(--muted); cursor: pointer; transition: all 0.2s;
}
.filter-tag:hover, .filter-tag.active { background: var(--forest); color: white; border-color: var(--forest); }

/* ===== CATEGORIES ===== */
.section { max-width: 1280px; margin: 0 auto; padding: 3rem 2rem; }
.section-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 2rem; }
.section-title { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: var(--forest); }
.section-link { color: var(--sage); font-weight: 600; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 0.3rem; }
.section-link:hover { color: var(--forest); }

.cat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem; }
.cat-card {
  background: white; border: 1.5px solid var(--border); border-radius: var(--radius);
  padding: 1.5rem 1rem; text-align: center; cursor: pointer; transition: all 0.25s;
  text-decoration: none; color: var(--text);
}
.cat-card:hover, .cat-card.active-cat {
  border-color: var(--sage); background: var(--forest); color: white;
  transform: translateY(-4px); box-shadow: var(--shadow);
}
.cat-icon { font-size: 2rem; margin-bottom: 0.5rem; display: block; }
.cat-name { font-size: 0.85rem; font-weight: 600; }
.cat-count { font-size: 0.75rem; color: var(--muted); margin-top: 0.2rem; }
.cat-card:hover .cat-count, .cat-card.active-cat .cat-count { color: var(--mint); }

/* ===== PROVIDER CARDS ===== */
.sort-bar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem; }
.results-count { font-size: 0.9rem; color: var(--muted); }
.results-count strong { color: var(--forest); }
.sort-options { display: flex; gap: 0.5rem; align-items: center; font-size: 0.85rem; color: var(--muted); }
.sort-options select { width: auto; padding: 0.45rem 2rem 0.45rem 0.8rem; font-size: 0.85rem; }

.provider-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem; }
.provider-card {
  background: white; border-radius: var(--radius); overflow: hidden;
  border: 1px solid var(--border); transition: all 0.3s; position: relative;
}
.provider-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); border-color: var(--mint); }
.card-banner {
  height: 90px; position: relative; overflow: hidden;
  display: flex; align-items: flex-start; justify-content: flex-end; padding: 0.75rem;
}
.card-badge {
  background: white; color: var(--forest); font-size: 0.72rem; font-weight: 700;
  padding: 0.3rem 0.7rem; border-radius: 50px; display: flex; align-items: center; gap: 0.3rem;
}
.card-badge.top { background: var(--amber); color: white; }
.card-body { padding: 1.25rem 1.5rem; }
.card-header { display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem; margin-top: -2.5rem; position: relative; }
.avatar-wrap { position: relative; }
.avatar-lg {
  width: 64px; height: 64px; border-radius: 50%;
  border: 3px solid white; display: flex; align-items: center; justify-content: center;
  color: white; font-weight: 800; font-size: 1.4rem;
  box-shadow: 0 2px 12px rgba(0,0,0,0.15); flex-shrink: 0;
}
.verified-badge {
  position: absolute; bottom: 0; right: 0;
  background: var(--sage); color: white; width: 20px; height: 20px;
  border-radius: 50%; display: flex; align-items: center; justify-content: center;
  font-size: 0.65rem; border: 2px solid white;
}
.card-info { padding-top: 2rem; flex: 1; }
.card-name { font-weight: 700; font-size: 1.05rem; color: var(--text); }
.card-cat { font-size: 0.78rem; font-weight: 600; color: var(--sage); text-transform: uppercase; letter-spacing: 0.05em; }
.card-location { font-size: 0.82rem; color: var(--muted); margin-top: 0.15rem; display: flex; align-items: center; gap: 0.3rem; }
.card-desc { font-size: 0.9rem; color: var(--muted); line-height: 1.6; margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.card-meta { display: flex; gap: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap; }
.meta-item { display: flex; align-items: center; gap: 0.3rem; font-size: 0.85rem; }
.meta-item .star { color: var(--amber); }
.meta-item .price { color: var(--sage); font-weight: 600; }
.card-tags { display: flex; gap: 0.4rem; flex-wrap: wrap; margin-bottom: 1.25rem; }
.tag { background: rgba(181,217,156,0.25); color: var(--sage); font-size: 0.72rem; font-weight: 600; padding: 0.25rem 0.65rem; border-radius: 50px; }
.card-footer { display: flex; gap: 0.75rem; }
.btn-book {
  flex: 1; background: var(--forest); color: white; border: none;
  padding: 0.75rem; border-radius: var(--radius-sm);
  font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 0.95rem;
  cursor: pointer; transition: all 0.25s; display: flex; align-items: center; justify-content: center; gap: 0.5rem;
}
.btn-book:hover { background: var(--sage); transform: translateY(-1px); }
.btn-fav {
  width: 44px; height: 44px; border-radius: var(--radius-sm);
  border: 1.5px solid var(--border); background: white;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; transition: all 0.2s; font-size: 1.1rem;
}
.btn-fav:hover { border-color: var(--coral); color: var(--coral); }
.btn-fav.faved { background: rgba(224,92,58,0.1); border-color: var(--coral); color: var(--coral); }

/* ===== LOAD MORE ===== */
.load-more-wrap { text-align: center; margin-top: 2.5rem; }

/* ===== HOW IT WORKS ===== */
.how-section { background: var(--forest); color: white; padding: 5rem 2rem; margin: 4rem 0; }
.how-inner { max-width: 1280px; margin: 0 auto; }
.how-title { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; text-align: center; margin-bottom: 0.75rem; }
.how-sub { text-align: center; color: var(--mint); margin-bottom: 3.5rem; font-size: 1.1rem; }
.steps-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; }
.step { text-align: center; padding: 1.5rem; }
.step-num {
  width: 56px; height: 56px; border-radius: 50%;
  border: 2px solid var(--mint); color: var(--mint);
  font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 1rem;
}
.step-icon { font-size: 2.5rem; margin-bottom: 1rem; display: block; }
.step h3 { font-size: 1rem; font-weight: 700; margin-bottom: 0.5rem; }
.step p { font-size: 0.88rem; color: var(--mint); line-height: 1.6; }

/* ===== TESTIMONIALS ===== */
.testi-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; }
.testi-card {
  background: white; border-radius: var(--radius); padding: 1.75rem;
  border: 1px solid var(--border); position: relative;
}
.testi-quote { font-size: 3rem; line-height: 1; color: var(--lime); font-family: 'Playfair Display', serif; margin-bottom: -0.5rem; }
.testi-text { font-size: 0.95rem; color: var(--muted); line-height: 1.7; margin-bottom: 1.25rem; }
.testi-author { display: flex; align-items: center; gap: 0.75rem; }
.testi-av { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.95rem; }
.testi-name { font-weight: 700; font-size: 0.9rem; }
.testi-role { font-size: 0.78rem; color: var(--muted); }
.testi-stars { color: var(--amber); font-size: 0.85rem; margin-bottom: 0.5rem; }

/* ===== BANNER CTA ===== */
.cta-section {
  max-width: 1280px; margin: 4rem auto; padding: 0 2rem;
}
.cta-inner {
  background: linear-gradient(135deg, var(--sage) 0%, var(--forest) 100%);
  border-radius: calc(var(--radius) * 1.5); padding: 4rem 3rem;
  display: grid; grid-template-columns: 1fr auto; gap: 2rem; align-items: center;
  position: relative; overflow: hidden;
}
.cta-inner::before {
  content: '';
  position: absolute; top: -50px; right: 200px;
  width: 200px; height: 200px;
  background: rgba(255,255,255,0.05); border-radius: 50%;
}
.cta-inner::after {
  content: '';
  position: absolute; bottom: -60px; right: 60px;
  width: 280px; height: 280px;
  background: rgba(255,255,255,0.05); border-radius: 50%;
}
.cta-title { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: white; margin-bottom: 0.75rem; }
.cta-sub { color: var(--mint); font-size: 1.05rem; }
.btn-cta { background: var(--amber); color: white; border: none; padding: 1rem 2.5rem; border-radius: 50px; font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; cursor: pointer; transition: all 0.25s; white-space: nowrap; box-shadow: 0 4px 16px rgba(232,168,56,0.4); }
.btn-cta:hover { background: #d09328; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(232,168,56,0.5); }

/* ===== FOOTER ===== */
footer {
  background: var(--text); color: #aaa;
  padding: 4rem 2rem 2rem;
}
.footer-inner { max-width: 1280px; margin: 0 auto; }
.footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem; }
.footer-brand .logo { color: white; font-size: 1.5rem; margin-bottom: 1rem; display: block; }
.footer-desc { font-size: 0.88rem; line-height: 1.7; margin-bottom: 1.25rem; }
.footer-social { display: flex; gap: 0.75rem; }
.social-btn { width: 36px; height: 36px; border-radius: var(--radius-sm); background: rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; font-size: 0.9rem; cursor: pointer; transition: all 0.2s; text-decoration: none; color: #aaa; }
.social-btn:hover { background: var(--sage); color: white; }
.footer-col h4 { color: white; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 1.25rem; }
.footer-col ul { list-style: none; }
.footer-col li { margin-bottom: 0.6rem; }
.footer-col a { color: #aaa; text-decoration: none; font-size: 0.88rem; transition: color 0.2s; }
.footer-col a:hover { color: var(--mint); }
.footer-bottom { padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; font-size: 0.82rem; }

/* ===== MODAL ===== */
.overlay {
  display: none; position: fixed; inset: 0;
  background: rgba(0,0,0,0.5); z-index: 1000;
  align-items: center; justify-content: center;
  backdrop-filter: blur(4px);
  padding: 1rem;
}
.overlay.open { display: flex; animation: fadeIn 0.2s; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

.modal {
  background: white; border-radius: calc(var(--radius) * 1.2);
  width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto;
  animation: slideUp 0.3s ease;
}
@keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

.modal-header {
  padding: 1.75rem 2rem 1.25rem;
  border-bottom: 1px solid var(--border);
  display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem;
}
.modal-header h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--forest); }
.modal-header p { font-size: 0.88rem; color: var(--muted); margin-top: 0.2rem; }
.btn-close { background: var(--cream); border: none; width: 36px; height: 36px; border-radius: 50%; cursor: pointer; font-size: 1.1rem; display: flex; align-items: center; justify-content: center; transition: all 0.2s; flex-shrink: 0; }
.btn-close:hover { background: var(--border); }

.modal-body { padding: 1.75rem 2rem; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.form-group { margin-bottom: 1.1rem; }
.form-group label { display: block; font-size: 0.85rem; font-weight: 600; color: var(--text); margin-bottom: 0.4rem; }
.form-group input, .form-group select, .form-group textarea {
  width: 100%; padding: 0.8rem 1rem; border: 1.5px solid var(--border);
  border-radius: var(--radius-sm); font-family: 'Outfit', sans-serif;
  font-size: 0.95rem; background: white; color: var(--text); transition: all 0.2s;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: var(--sage); box-shadow: 0 0 0 3px rgba(58,107,74,0.1); }
.form-group textarea { resize: vertical; min-height: 90px; }
.btn-submit {
  width: 100%; background: var(--forest); color: white; border: none;
  padding: 1rem; border-radius: var(--radius-sm);
  font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700;
  cursor: pointer; transition: all 0.25s; margin-top: 0.5rem;
  display: flex; align-items: center; justify-content: center; gap: 0.5rem;
}
.btn-submit:hover { background: var(--sage); }

.success-box {
  display: none; background: rgba(126,184,154,0.15); border: 1.5px solid var(--mint);
  border-radius: var(--radius-sm); padding: 1.25rem;
  text-align: center; margin-bottom: 1rem;
}
.success-box .icon { font-size: 2.5rem; margin-bottom: 0.5rem; }
.success-box h3 { color: var(--forest); font-weight: 700; margin-bottom: 0.25rem; }
.success-box p { color: var(--muted); font-size: 0.88rem; }

/* ===== TOAST ===== */
.toast {
  position: fixed; bottom: 2rem; right: 2rem;
  background: var(--forest); color: white;
  padding: 1rem 1.5rem; border-radius: var(--radius-sm);
  box-shadow: var(--shadow-lg); z-index: 9999;
  font-weight: 600; font-size: 0.9rem;
  display: flex; align-items: center; gap: 0.5rem;
  transform: translateY(100px); opacity: 0;
  transition: all 0.3s cubic-bezier(.34,1.56,.64,1);
}
.toast.show { transform: translateY(0); opacity: 1; }

/* ===== RATING STARS ===== */
.star-rating { display: flex; gap: 0.3rem; font-size: 1.5rem; cursor: pointer; margin: 0.5rem 0 1rem; }
.star-rating span { color: var(--border); transition: color 0.15s; }
.star-rating span.lit { color: var(--amber); }

/* ===== PROFILE MODAL ===== */
.tabs { display: flex; gap: 0; border-bottom: 1px solid var(--border); margin-bottom: 1.5rem; }
.tab {
  padding: 0.75rem 1.25rem; background: none; border: none;
  font-family: 'Outfit', sans-serif; font-size: 0.9rem; font-weight: 600;
  color: var(--muted); cursor: pointer; border-bottom: 2px solid transparent;
  margin-bottom: -1px; transition: all 0.2s;
}
.tab.active { color: var(--forest); border-bottom-color: var(--forest); }
.tab-content { display: none; }
.tab-content.active { display: block; animation: fadeIn 0.3s; }

/* ===== EMPTY STATE ===== */
.empty-state { text-align: center; padding: 4rem 2rem; color: var(--muted); }
.empty-state .icon { font-size: 3.5rem; margin-bottom: 1rem; }
.empty-state h3 { font-size: 1.2rem; font-weight: 700; color: var(--text); margin-bottom: 0.5rem; }

/* ===== SCROLLTOP ===== */
.scrolltop {
  position: fixed; bottom: 2rem; left: 2rem;
  width: 44px; height: 44px; border-radius: 50%;
  background: var(--forest); color: white; border: none;
  font-size: 1.2rem; cursor: pointer; z-index: 800;
  display: flex; align-items: center; justify-content: center;
  box-shadow: var(--shadow); transition: all 0.3s;
  opacity: 0; transform: translateY(20px); pointer-events: none;
}
.scrolltop.visible { opacity: 1; transform: translateY(0); pointer-events: auto; }
.scrolltop:hover { background: var(--sage); transform: translateY(-2px); }

/* ===== RESPONSIVE ===== */
@media (max-width: 900px) {
  .hero { grid-template-columns: 1fr; }
  .hero-visual { display: none; }
  .search-bar { grid-template-columns: 1fr 1fr; }
  .search-bar .search-btn { grid-column: span 2; }
  .footer-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
  .cta-inner { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
  .nav-links { display: none; }
  .burger { display: flex; flex-direction: column; gap: 4px; }
  .burger span { width: 24px; height: 2px; background: var(--text); display: block; border-radius: 2px; transition: all 0.3s; }
  .hero h1 { font-size: 2.2rem; }
  .search-bar { grid-template-columns: 1fr; }
  .search-bar .search-btn { grid-column: span 1; }
  .footer-grid { grid-template-columns: 1fr; }
  .form-row { grid-template-columns: 1fr; }
  .hero-stats { gap: 1rem; }
}

/* Mobile nav */
.mobile-nav {
  display: none; position: fixed; inset: 0; top: 64px;
  background: white; z-index: 800; padding: 2rem;
  flex-direction: column; gap: 1rem;
}
.mobile-nav.open { display: flex; }
.mobile-nav a { font-size: 1.1rem; font-weight: 600; color: var(--text); text-decoration: none; padding: 0.75rem 0; border-bottom: 1px solid var(--border); }

/* Loading skeleton */
@keyframes shimmer {
  0% { background-position: -400px 0; }
  100% { background-position: 400px 0; }
}
.skeleton {
  background: linear-gradient(90deg, var(--border) 25%, var(--cream) 50%, var(--border) 75%);
  background-size: 400px 100%;
  animation: shimmer 1.4s infinite;
  border-radius: 6px;
}
</style>
</head>
<body>

<!-- HEADER -->
<header id="mainHeader">
  <nav>
    <a href="#" class="logo">Servi<span class="logo-dot">•</span>Local</a>
    <ul class="nav-links">
      <li><a href="#categories" class="active">Catégories</a></li>
      <li><a href="#providers">Prestataires</a></li>
      <li><a href="#how">Comment ça marche</a></li>
      <li><a href="#" onclick="openLoginModal()">Se connecter</a></li>
      <li><a href="#" class="btn-nav" onclick="openRegisterModal()">Rejoindre</a></li>
    </ul>
    <button class="burger" id="burger" onclick="toggleMobileMenu()" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </nav>
</header>

<div class="mobile-nav" id="mobileNav">
  <a href="#categories" onclick="toggleMobileMenu()">Catégories</a>
  <a href="#providers" onclick="toggleMobileMenu()">Prestataires</a>
  <a href="#how" onclick="toggleMobileMenu()">Comment ça marche</a>
  <a href="#" onclick="openLoginModal(); toggleMobileMenu()">Se connecter</a>
  <a href="#" onclick="openRegisterModal(); toggleMobileMenu()">Rejoindre gratuitement</a>
</div>

<!-- HERO -->
<section class="hero">
  <div>
    <div class="hero-badge">✦ Réseau de confiance local</div>
    <h1>Trouvez l'expert local <em>idéal</em> en un instant.</h1>
    <p>Réservez des services de qualité autour de vous. Plombiers, coiffeurs, informaticiens — tous vérifiés, tous disponibles.</p>
    <div class="hero-actions">
      <button class="btn-primary" onclick="document.getElementById('providers').scrollIntoView({behavior:'smooth'})">
        🔍 Explorer les services
      </button>
      <button class="btn-outline" onclick="openRegisterModal()">
        ✦ Devenir prestataire
      </button>
    </div>
    <div class="hero-stats">
      <div class="stat"><span class="stat-num" id="cntProv">—</span><span class="stat-label">Prestataires</span></div>
      <div class="stat"><span class="stat-num" id="cntBook">—</span><span class="stat-label">Réservations</span></div>
      <div class="stat"><span class="stat-num" id="cntSat">—</span><span class="stat-label">% Satisfaction</span></div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="hero-bg-blob"></div>
    <div class="hero-card-float hc1">
      <div class="hc-avatar" style="background:#2C5F2D">A</div>
      <div class="hc-name">Amine Cherkaoui</div>
      <div class="hc-cat">Plomberie</div>
      <div class="hc-stars">★★★★★</div>
    </div>
    <div class="hero-card-float hc2">
      <div class="hc-avatar" style="background:#7EB89A">S</div>
      <div class="hc-name">Sara Moukhliss</div>
      <div class="hc-cat">Coiffure</div>
      <div class="hc-stars">★★★★★</div>
    </div>
    <div class="hero-card-float hc3">
      <div class="hc-avatar" style="background:#E8A838">K</div>
      <div class="hc-name">Karim Ziani</div>
      <div class="hc-cat">Informatique</div>
      <div class="hc-stars">★★★★☆</div>
    </div>
  </div>
</section>

<!-- SEARCH -->
<div style="max-width:1280px;margin:0 auto;padding:0 2rem">
  <div class="search-wrap">
    <div class="search-title">Rechercher un service</div>
    <div class="search-bar">
      <div class="search-input-wrap">
        <span class="icon">🔍</span>
        <input type="text" id="searchName" placeholder="Nom ou service..." oninput="filterData()">
      </div>
      <div class="search-input-wrap">
        <span class="icon">📍</span>
        <input type="text" id="searchCity" placeholder="Ville..." oninput="filterData()">
      </div>
      <div class="search-input-wrap">
        <span class="icon">📋</span>
        <select id="searchCat" onchange="filterData()" style="padding-left:2.5rem">
          <option value="tous">Toutes les catégories</option>
          <option value="plomberie">Plomberie</option>
          <option value="coiffure">Coiffure</option>
          <option value="informatique">Informatique</option>
          <option value="electricite">Électricité</option>
          <option value="jardinage">Jardinage</option>
          <option value="menage">Ménage</option>
          <option value="transport">Transport</option>
          <option value="peinture">Peinture</option>
        </select>
      </div>
      <button class="search-btn" onclick="filterData()">
        <span>Rechercher</span> →
      </button>
    </div>
    <div class="search-filters" id="searchFilters">
      <span class="filter-tag active" onclick="setFilter(this,'tous')">Tous</span>
      <span class="filter-tag" onclick="setFilter(this,'top')">⭐ Top notés</span>
      <span class="filter-tag" onclick="setFilter(this,'disponible')">🟢 Disponibles</span>
      <span class="filter-tag" onclick="setFilter(this,'verified')">✓ Vérifiés</span>
      <span class="filter-tag" onclick="setFilter(this,'nouveau')">🆕 Nouveaux</span>
    </div>
  </div>
</div>

<!-- CATEGORIES -->
<div class="section" id="categories">
  <div class="section-header">
    <h2 class="section-title">Explorer par catégorie</h2>
    <a href="#providers" class="section-link">Voir tout →</a>
  </div>
  <div class="cat-grid" id="catGrid"></div>
</div>

<!-- PROVIDERS -->
<div class="section" id="providers">
  <div class="section-header">
    <h2 class="section-title">Prestataires disponibles</h2>
  </div>
  <div class="sort-bar">
    <div class="results-count" id="resultsCount">Chargement...</div>
    <div class="sort-options">
      Trier par :
      <select id="sortSelect" onchange="filterData()" style="padding:0.4rem 1.8rem 0.4rem 0.6rem;margin-left:0.5rem">
        <option value="rating">Note</option>
        <option value="name">Nom</option>
        <option value="price_asc">Prix ↑</option>
        <option value="price_desc">Prix ↓</option>
      </select>
    </div>
  </div>
  <div class="provider-grid" id="providerGrid"></div>
  <div class="load-more-wrap" id="loadMoreWrap" style="display:none">
    <button class="btn-outline" onclick="loadMore()">Charger plus ↓</button>
  </div>
</div>

<!-- HOW IT WORKS -->
<div class="how-section" id="how">
  <div class="how-inner">
    <h2 class="how-title">Comment ça fonctionne ?</h2>
    <p class="how-sub">En 4 étapes simples, trouvez et réservez le service dont vous avez besoin</p>
    <div class="steps-grid">
      <div class="step">
        <span class="step-icon">🔍</span>
        <div class="step-num">1</div>
        <h3>Recherchez</h3>
        <p>Entrez le service que vous cherchez et votre ville. Parcourez les profils détaillés.</p>
      </div>
      <div class="step">
        <span class="step-icon">👤</span>
        <div class="step-num">2</div>
        <h3>Choisissez</h3>
        <p>Comparez les avis, les tarifs et les disponibilités. Sélectionnez le prestataire idéal.</p>
      </div>
      <div class="step">
        <span class="step-icon">📅</span>
        <div class="step-num">3</div>
        <h3>Réservez</h3>
        <p>Choisissez votre créneau horaire et confirmez votre rendez-vous en ligne.</p>
      </div>
      <div class="step">
        <span class="step-icon">⭐</span>
        <div class="step-num">4</div>
        <h3>Évaluez</h3>
        <p>Après votre service, laissez un avis pour aider la communauté.</p>
      </div>
    </div>
  </div>
</div>

<!-- TESTIMONIALS -->
<div class="section">
  <div class="section-header">
    <h2 class="section-title">Ce que disent nos clients</h2>
  </div>
  <div class="testi-grid" id="testiGrid"></div>
</div>

<!-- CTA BANNER -->
<div class="cta-section">
  <div class="cta-inner">
    <div>
      <h2 class="cta-title">Vous êtes un professionnel ?<br>Rejoignez notre réseau !</h2>
      <p class="cta-sub">Développez votre clientèle, gérez vos réservations, augmentez vos revenus.</p>
    </div>
    <button class="btn-cta" onclick="openRegisterModal()">Créer mon profil gratuit →</button>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-grid">
      <div class="footer-brand">
        <span class="logo">Servi<span class="logo-dot">•</span>Local</span>
        <p class="footer-desc">La plateforme qui connecte les habitants avec les meilleurs prestataires de services locaux. Confiance, qualité, proximité.</p>
        <div class="footer-social">
          <a href="#" class="social-btn">f</a>
          <a href="#" class="social-btn">in</a>
          <a href="#" class="social-btn">tw</a>
          <a href="#" class="social-btn">ig</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <li><a href="#">Plomberie</a></li>
          <li><a href="#">Coiffure</a></li>
          <li><a href="#">Informatique</a></li>
          <li><a href="#">Électricité</a></li>
          <li><a href="#">Jardinage</a></li>
          <li><a href="#">Ménage</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Entreprise</h4>
        <ul>
          <li><a href="#">À propos</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Presse</a></li>
          <li><a href="#">Carrières</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Aide</h4>
        <ul>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Sécurité</a></li>
          <li><a href="#">Conditions</a></li>
          <li><a href="#">Confidentialité</a></li>
          <li><a href="#">Signaler un problème</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2025 ServiLocal. Tous droits réservés.</span>
      <span>Fait avec ♥ au Maroc</span>
    </div>
  </div>
</footer>

<!-- BOOKING MODAL -->
<div class="overlay" id="bookingOverlay">
  <div class="modal">
    <div class="modal-header">
      <div>
        <h2 id="modalTitle">Réserver un service</h2>
        <p id="modalSubtitle">Remplissez le formulaire pour confirmer votre rendez-vous</p>
      </div>
      <button class="btn-close" onclick="closeModal('booking')">✕</button>
    </div>
    <div class="modal-body">
      <div class="success-box" id="successBox">
        <div class="icon">✅</div>
        <h3>Réservation confirmée !</h3>
        <p>Vous recevrez une confirmation par email. Le prestataire vous contactera bientôt.</p>
      </div>
      <form id="bookingForm" onsubmit="submitBooking(event)">
        <input type="hidden" id="selectedProvider">
        <div class="form-row">
          <div class="form-group">
            <label>Prénom & Nom *</label>
            <input type="text" name="name" required placeholder="Votre nom complet">
          </div>
          <div class="form-group">
            <label>Téléphone *</label>
            <input type="tel" name="phone" required placeholder="0600000000">
          </div>
        </div>
        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="email" required placeholder="votre@email.com">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Date souhaitée *</label>
            <input type="date" name="date" required id="bookDate">
          </div>
          <div class="form-group">
            <label>Heure *</label>
            <input type="time" name="time" required>
          </div>
        </div>
        <div class="form-group">
          <label>Adresse d'intervention</label>
          <input type="text" name="address" placeholder="Votre adresse complète">
        </div>
        <div class="form-group">
          <label>Description du besoin</label>
          <textarea name="details" placeholder="Décrivez votre besoin en détail..."></textarea>
        </div>
        <button type="submit" class="btn-submit">
          📅 Confirmer la réservation
        </button>
      </form>
    </div>
  </div>
</div>

<!-- REVIEW MODAL -->
<div class="overlay" id="reviewOverlay">
  <div class="modal">
    <div class="modal-header">
      <div>
        <h2>Laisser un avis</h2>
        <p id="reviewSubtitle">Votre avis aide la communauté !</p>
      </div>
      <button class="btn-close" onclick="closeModal('review')">✕</button>
    </div>
    <div class="modal-body">
      <div class="success-box" id="reviewSuccessBox">
        <div class="icon">⭐</div>
        <h3>Merci pour votre avis !</h3>
        <p>Votre évaluation a bien été enregistrée.</p>
      </div>
      <form id="reviewForm" onsubmit="submitReview(event)">
        <input type="hidden" id="selectedReviewProvider">
        <div class="form-group">
          <label>Votre note *</label>
          <div class="star-rating" id="starRating">
            <span onclick="setStars(1)">★</span>
            <span onclick="setStars(2)">★</span>
            <span onclick="setStars(3)">★</span>
            <span onclick="setStars(4)">★</span>
            <span onclick="setStars(5)">★</span>
          </div>
          <input type="hidden" name="stars" id="starsInput" value="0">
        </div>
        <div class="form-group">
          <label>Votre prénom *</label>
          <input type="text" name="reviewName" required placeholder="Votre prénom">
        </div>
        <div class="form-group">
          <label>Votre commentaire *</label>
          <textarea name="comment" required placeholder="Décrivez votre expérience..." style="min-height:110px"></textarea>
        </div>
        <button type="submit" class="btn-submit">
          ⭐ Publier l'avis
        </button>
      </form>
    </div>
  </div>
</div>

<!-- LOGIN MODAL -->
<div class="overlay" id="loginOverlay">
  <div class="modal">
    <div class="modal-header">
      <div><h2>Se connecter</h2><p>Accédez à votre espace personnel</p></div>
      <button class="btn-close" onclick="closeModal('login')">✕</button>
    </div>
    <div class="modal-body">
      <div class="tabs">
        <button class="tab active" onclick="switchTab(this,'loginTab')">Connexion</button>
        <button class="tab" onclick="switchTab(this,'registerTab')">Inscription</button>
      </div>
      <div class="tab-content active" id="loginTab">
        <form onsubmit="fakeLogin(event)">
          <div class="form-group"><label>Email</label><input type="email" required placeholder="votre@email.com"></div>
          <div class="form-group"><label>Mot de passe</label><input type="password" required placeholder="••••••••"></div>
          <button type="submit" class="btn-submit">Se connecter →</button>
          <p style="text-align:center;margin-top:1rem;font-size:0.85rem;color:var(--muted)"><a href="#" style="color:var(--sage)">Mot de passe oublié ?</a></p>
        </form>
      </div>
      <div class="tab-content" id="registerTab">
        <form onsubmit="fakeRegister(event)">
          <div class="form-row">
            <div class="form-group"><label>Prénom</label><input type="text" required placeholder="Prénom"></div>
            <div class="form-group"><label>Nom</label><input type="text" required placeholder="Nom"></div>
          </div>
          <div class="form-group"><label>Email</label><input type="email" required placeholder="votre@email.com"></div>
          <div class="form-group"><label>Mot de passe</label><input type="password" required placeholder="Minimum 8 caractères"></div>
          <div class="form-group">
            <label>Je suis</label>
            <select style="padding:0.8rem 1rem">
              <option>Un client cherchant des services</option>
              <option>Un prestataire de services</option>
            </select>
          </div>
          <button type="submit" class="btn-submit">Créer mon compte →</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- REGISTER MODAL (Provider) -->
<div class="overlay" id="registerOverlay">
  <div class="modal">
    <div class="modal-header">
      <div><h2>Devenir Prestataire</h2><p>Créez votre profil professionnel gratuitement</p></div>
      <button class="btn-close" onclick="closeModal('register')">✕</button>
    </div>
    <div class="modal-body">
      <div class="success-box" id="regSuccessBox">
        <div class="icon">🎉</div>
        <h3>Profil créé avec succès !</h3>
        <p>Votre profil sera validé sous 24h. Bienvenue dans la famille ServiLocal !</p>
      </div>
      <form id="registerForm" onsubmit="submitProvider(event)">
        <div class="form-row">
          <div class="form-group"><label>Prénom & Nom *</label><input type="text" name="prov_name" required placeholder="Votre nom complet"></div>
          <div class="form-group"><label>Téléphone *</label><input type="tel" name="prov_phone" required placeholder="0600000000"></div>
        </div>
        <div class="form-group"><label>Email *</label><input type="email" name="prov_email" required placeholder="votre@email.com"></div>
        <div class="form-row">
          <div class="form-group">
            <label>Catégorie *</label>
            <select name="prov_cat" required style="padding:0.8rem 1rem">
              <option value="">Choisir...</option>
              <option value="plomberie">Plomberie</option>
              <option value="coiffure">Coiffure</option>
              <option value="informatique">Informatique</option>
              <option value="electricite">Électricité</option>
              <option value="jardinage">Jardinage</option>
              <option value="menage">Ménage</option>
              <option value="transport">Transport</option>
              <option value="peinture">Peinture</option>
            </select>
          </div>
          <div class="form-group"><label>Ville *</label><input type="text" name="prov_city" required placeholder="Casablanca"></div>
        </div>
        <div class="form-group"><label>Tarif horaire (DH)</label><input type="text" name="prov_price" placeholder="Ex: À partir de 150 DH/h"></div>
        <div class="form-group"><label>Description de vos services *</label><textarea name="prov_desc" required placeholder="Décrivez votre expertise, vos années d'expérience..."></textarea></div>
        <button type="submit" class="btn-submit">🚀 Créer mon profil</button>
      </form>
    </div>
  </div>
</div>

<!-- PROVIDER DETAIL MODAL -->
<div class="overlay" id="detailOverlay">
  <div class="modal" style="max-width:640px">
    <div class="modal-header">
      <div id="detailHeader"></div>
      <button class="btn-close" onclick="closeModal('detail')">✕</button>
    </div>
    <div class="modal-body" id="detailBody"></div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<!-- SCROLL TO TOP -->
<button class="scrolltop" id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Retour en haut">↑</button>

<script>
// ===== DATA =====
const categories = [
  {id:'plomberie', name:'Plomberie', icon:'🔧', color:'#2563EB'},
  {id:'coiffure', name:'Coiffure', icon:'💇', color:'#7C3AED'},
  {id:'informatique', name:'Informatique', icon:'💻', color:'#059669'},
  {id:'electricite', name:'Électricité', icon:'⚡', color:'#D97706'},
  {id:'jardinage', name:'Jardinage', icon:'🌿', color:'#16A34A'},
  {id:'menage', name:'Ménage', icon:'🏠', color:'#DC2626'},
  {id:'transport', name:'Transport', icon:'🚗', color:'#0891B2'},
  {id:'peinture', name:'Peinture', icon:'🎨', color:'#EA580C'},
];

let providers = [
  {id:1, name:'Amine Cherkaoui', category:'plomberie', city:'Casablanca', rating:4.9, reviews:87, price:'150 DH/h', description:'Plombier certifié avec 12 ans d\'expérience. Dépannage urgent, installation sanitaire, rénovation complète.', color:'#1C3D2E', verified:true, available:true, badge:'top', tags:['Urgences','Installation','Rénovation']},
  {id:2, name:'Sara Moukhliss', category:'coiffure', city:'Rabat', rating:4.8, reviews:134, price:'80 DH', description:'Coiffeuse professionnelle spécialisée en colorations et coupes modernes. Salon à domicile disponible.', color:'#7C3AED', verified:true, available:true, badge:'', tags:['Coloration','Coupe','Domicile']},
  {id:3, name:'Karim Ziani', category:'informatique', city:'Casablanca', rating:4.7, reviews:62, price:'200 DH/h', description:'Expert en dépannage informatique, réseaux et cybersécurité. Interventions rapides et solutions durables.', color:'#059669', verified:true, available:false, badge:'', tags:['Dépannage','Réseau','Sécurité']},
  {id:4, name:'Hassan El Fassi', category:'electricite', city:'Fès', rating:4.6, reviews:45, price:'120 DH/h', description:'Électricien agréé, travaux neufs et rénovation. Mise aux normes, domotique, panneaux solaires.', color:'#D97706', verified:true, available:true, badge:'', tags:['Rénovation','Solaire','Domotique']},
  {id:5, name:'Fatima Benali', category:'menage', city:'Marrakech', rating:4.9, reviews:203, price:'60 DH/h', description:'Service de ménage professionnel, repassage, garde d\'enfants. Disponible en semaine et week-end.', color:'#DC2626', verified:true, available:true, badge:'top', tags:['Ménage','Repassage','Garde enfants']},
  {id:6, name:'Youssef Idrissi', category:'jardinage', city:'Casablanca', rating:4.5, reviews:38, price:'100 DH/h', description:'Paysagiste et jardinier expérimenté. Création, entretien de jardins, taille d\'arbres, gazon.', color:'#16A34A', verified:false, available:true, badge:'nouveau', tags:['Entretien','Paysage','Taille']},
  {id:7, name:'Nadia Tazi', category:'coiffure', city:'Casablanca', rating:4.7, reviews:91, price:'100 DH', description:'Styliste capillaire spécialisée en soins kératine, lissages brésiliens et coiffures de mariées.', color:'#9333EA', verified:true, available:true, badge:'', tags:['Kératine','Mariée','Soins']},
  {id:8, name:'Mehdi Amrani', category:'informatique', city:'Rabat', rating:4.8, reviews:55, price:'180 DH/h', description:'Développeur web et formateur en informatique. Création de sites, formations bureautique, dépannage.', color:'#0284C7', verified:true, available:true, badge:'', tags:['Web','Formation','Dépannage']},
  {id:9, name:'Omar Benchrifa', category:'peinture', city:'Casablanca', rating:4.6, reviews:72, price:'130 DH/h', description:'Peintre en bâtiment professionnel. Intérieur, extérieur, enduits décoratifs, ragréage.', color:'#EA580C', verified:true, available:true, badge:'', tags:['Intérieur','Décoratif','Enduit']},
  {id:10, name:'Aicha Lahlou', category:'transport', city:'Casablanca', rating:4.4, reviews:29, price:'250 DH/trajet', description:'Transport de personnes, déménagement léger, courses et livraisons. Véhicule récent et propre.', color:'#0891B2', verified:false, available:true, badge:'nouveau', tags:['Déménagement','Courses','Livraison']},
];

const testimonials = [
  {name:'Mariam B.', role:'Cliente à Casablanca', text:'Amine a réparé ma fuite en moins de 2h. Professionnel, ponctuel et très compétent. Je recommande vivement !', stars:5, color:'#1C3D2E'},
  {name:'Khalid E.', role:'Client à Rabat', text:'Sara est une artiste ! Ma coupe est parfaite et l\'ambiance est super agréable. Je reviendrai sans hésiter.', stars:5, color:'#7C3AED'},
  {name:'Leila N.', role:'Cliente à Marrakech', text:'Fatima est incroyable, mon appartement n\'a jamais été aussi propre. Très professionnelle et fiable.', stars:5, color:'#DC2626'},
  {name:'Ahmed S.', role:'Client à Fès', text:'Hassan a mis à niveau toute mon installation électrique. Travail soigné, respect des délais. Excellent !', stars:4, color:'#D97706'},
  {name:'Zineb O.', role:'Cliente à Casablanca', text:'La plateforme est très simple à utiliser et les prestataires sont vraiment de qualité. Je suis conquise !', stars:5, color:'#059669'},
  {name:'Rachid M.', role:'Client à Rabat', text:'Mehdi m\'a aidé à créer mon site web en quelques jours. Il est compétent, disponible et les tarifs sont corrects.', stars:5, color:'#0284C7'},
];

let favorites = JSON.parse(localStorage.getItem('sl_favs') || '[]');
let currentFilter = 'tous';
let currentPage = 1;
const ITEMS_PER_PAGE = 6;
let filteredProviders = [...providers];
let selectedStars = 0;
let userBookings = JSON.parse(localStorage.getItem('sl_bookings') || '[]');
let userReviews = JSON.parse(localStorage.getItem('sl_reviews') || '[]');

// ===== INIT =====
function init() {
  animateCounters();
  renderCategories();
  filterData();
  renderTestimonials();
  setMinDate();
  updateCategoryCounts();
  window.addEventListener('scroll', onScroll);
}

function setMinDate() {
  const today = new Date().toISOString().split('T')[0];
  const dateInput = document.getElementById('bookDate');
  if (dateInput) dateInput.min = today;
}

function animateCounters() {
  animateNum('cntProv', providers.length, '');
  animateNum('cntBook', userBookings.length + 1240, '');
  animateNum('cntSat', 98, '%');
}

function animateNum(id, target, suffix) {
  const el = document.getElementById(id);
  let count = 0;
  const step = Math.ceil(target / 50);
  const timer = setInterval(() => {
    count = Math.min(count + step, target);
    el.textContent = count + suffix;
    if (count >= target) clearInterval(timer);
  }, 30);
}

// ===== CATEGORIES =====
function renderCategories() {
  const catCounts = {};
  providers.forEach(p => catCounts[p.category] = (catCounts[p.category] || 0) + 1);
  document.getElementById('catGrid').innerHTML = [
    `<div class="cat-card" onclick="filterByCategory('tous',this)"><span class="cat-icon">✦</span><div class="cat-name">Tous</div><div class="cat-count">${providers.length} pros</div></div>`
  ].concat(categories.map(c => `
    <div class="cat-card" onclick="filterByCategory('${c.id}',this)">
      <span class="cat-icon">${c.icon}</span>
      <div class="cat-name">${c.name}</div>
      <div class="cat-count">${catCounts[c.id] || 0} pros</div>
    </div>
  `)).join('');
}

function filterByCategory(cat, el) {
  document.querySelectorAll('.cat-card').forEach(c => c.classList.remove('active-cat'));
  el.classList.add('active-cat');
  document.getElementById('searchCat').value = cat === 'tous' ? 'tous' : cat;
  filterData();
  document.getElementById('providers').scrollIntoView({behavior:'smooth'});
}

function updateCategoryCounts() {}

// ===== FILTER =====
function setFilter(el, val) {
  currentFilter = val;
  document.querySelectorAll('.filter-tag').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
  filterData();
}

function filterData() {
  const name = document.getElementById('searchName').value.toLowerCase().trim();
  const city = document.getElementById('searchCity').value.toLowerCase().trim();
  const cat = document.getElementById('searchCat').value;
  const sort = document.getElementById('sortSelect').value;

  filteredProviders = providers.filter(p => {
    const matchName = !name || p.name.toLowerCase().includes(name) || p.category.toLowerCase().includes(name) || (p.tags && p.tags.some(t => t.toLowerCase().includes(name)));
    const matchCity = !city || p.city.toLowerCase().includes(city);
    const matchCat = cat === 'tous' || p.category === cat;
    let matchFilter = true;
    if (currentFilter === 'top') matchFilter = p.rating >= 4.8;
    if (currentFilter === 'disponible') matchFilter = p.available;
    if (currentFilter === 'verified') matchFilter = p.verified;
    if (currentFilter === 'nouveau') matchFilter = p.badge === 'nouveau';
    return matchName && matchCity && matchCat && matchFilter;
  });

  // Sort
  filteredProviders.sort((a, b) => {
    if (sort === 'rating') return b.rating - a.rating;
    if (sort === 'name') return a.name.localeCompare(b.name);
    if (sort === 'price_asc') return parseInt(a.price) - parseInt(b.price);
    if (sort === 'price_desc') return parseInt(b.price) - parseInt(a.price);
    return 0;
  });

  currentPage = 1;
  renderProviders();
}

// ===== RENDER PROVIDERS =====
function renderProviders() {
  const grid = document.getElementById('providerGrid');
  const count = document.getElementById('resultsCount');
  const total = filteredProviders.length;
  const shown = filteredProviders.slice(0, currentPage * ITEMS_PER_PAGE);

  count.innerHTML = `<strong>${total}</strong> prestataire${total > 1 ? 's' : ''} trouvé${total > 1 ? 's' : ''}`;

  if (total === 0) {
    grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><div class="icon">🔍</div><h3>Aucun résultat</h3><p>Essayez d'autres mots-clés ou catégories.</p></div>`;
    document.getElementById('loadMoreWrap').style.display = 'none';
    return;
  }

  grid.innerHTML = shown.map(p => buildCard(p)).join('');
  document.getElementById('loadMoreWrap').style.display = total > shown.length ? 'block' : 'none';
}

function buildCard(p) {
  const isFav = favorites.includes(p.id);
  const stars = '★'.repeat(Math.floor(p.rating)) + (p.rating % 1 >= 0.5 ? '½' : '');
  const bannerBg = hexToRGBA(p.color, 0.12);
  const catInfo = categories.find(c => c.id === p.category) || {icon:'✦'};
  const badgeHtml = p.badge === 'top'
    ? `<span class="card-badge top">⭐ Top Prestataire</span>`
    : p.badge === 'nouveau'
    ? `<span class="card-badge">🆕 Nouveau</span>`
    : '';
  const tagsHtml = (p.tags || []).map(t => `<span class="tag">${t}</span>`).join('');

  return `
  <div class="provider-card" id="card-${p.id}">
    <div class="card-banner" style="background:${bannerBg}">
      <span style="position:absolute;left:1.25rem;top:1.25rem;font-size:2.5rem;opacity:0.4">${catInfo.icon}</span>
      ${badgeHtml}
    </div>
    <div class="card-body">
      <div class="card-header">
        <div class="avatar-wrap">
          <div class="avatar-lg" style="background:${p.color}">${p.name[0]}</div>
          ${p.verified ? '<div class="verified-badge" title="Prestataire vérifié">✓</div>' : ''}
        </div>
        <div class="card-info">
          <div class="card-name">${p.name}</div>
          <div class="card-cat">${p.category}</div>
          <div class="card-location">📍 ${p.city} · ${p.available ? '<span style="color:#16A34A">● Disponible</span>' : '<span style="color:#DC2626">● Indisponible</span>'}</div>
        </div>
      </div>
      <p class="card-desc">${p.description}</p>
      <div class="card-meta">
        <div class="meta-item"><span class="star">${stars}</span> <strong>${p.rating}</strong> <span style="color:var(--muted)">(${p.reviews} avis)</span></div>
        <div class="meta-item"><span class="price">💰 ${p.price}</span></div>
      </div>
      <div class="card-tags">${tagsHtml}</div>
      <div class="card-footer">
        <button class="btn-book" onclick="openBookingModal('${p.name}', ${p.id})">📅 Réserver</button>
        <button class="btn-fav ${isFav ? 'faved' : ''}" onclick="toggleFav(${p.id}, this)" title="Favoris">${isFav ? '❤️' : '🤍'}</button>
        <button class="btn-fav" onclick="openDetailModal(${p.id})" title="Voir profil" style="font-size:0.85rem;font-weight:700">👁</button>
      </div>
    </div>
  </div>`;
}

function hexToRGBA(hex, alpha) {
  const r = parseInt(hex.slice(1,3),16), g = parseInt(hex.slice(3,5),16), b = parseInt(hex.slice(5,7),16);
  return `rgba(${r},${g},${b},${alpha})`;
}

function loadMore() {
  currentPage++;
  renderProviders();
}

// ===== FAVORITES =====
function toggleFav(id, btn) {
  if (favorites.includes(id)) {
    favorites = favorites.filter(f => f !== id);
    btn.classList.remove('faved');
    btn.textContent = '🤍';
    showToast('❤️ Retiré des favoris');
  } else {
    favorites.push(id);
    btn.classList.add('faved');
    btn.textContent = '❤️';
    showToast('❤️ Ajouté aux favoris !');
  }
  localStorage.setItem('sl_favs', JSON.stringify(favorites));
}

// ===== MODALS =====
function openModal(id) { document.getElementById(id+'Overlay').classList.add('open'); }
function closeModal(id) {
  document.getElementById(id+'Overlay').classList.remove('open');
  if (id === 'booking') {
    document.getElementById('successBox').style.display = 'none';
    document.getElementById('bookingForm').style.display = 'block';
    document.getElementById('bookingForm').reset();
  }
  if (id === 'review') {
    document.getElementById('reviewSuccessBox').style.display = 'none';
    document.getElementById('reviewForm').style.display = 'block';
    document.getElementById('reviewForm').reset();
    selectedStars = 0; updateStars();
  }
  if (id === 'register') {
    document.getElementById('regSuccessBox').style.display = 'none';
    document.getElementById('registerForm').style.display = 'block';
    document.getElementById('registerForm').reset();
  }
}

document.querySelectorAll('.overlay').forEach(ov => {
  ov.addEventListener('click', e => { if (e.target === ov) { const id = ov.id.replace('Overlay',''); closeModal(id); }});
});

function openBookingModal(name, id) {
  document.getElementById('selectedProvider').value = name;
  document.getElementById('modalTitle').textContent = 'Réserver avec ' + name;
  document.getElementById('modalSubtitle').textContent = 'Remplissez le formulaire pour confirmer votre rendez-vous';
  openModal('booking');
}

function openLoginModal() { openModal('login'); }
function openRegisterModal() { openModal('register'); }

function openDetailModal(id) {
  const p = providers.find(pr => pr.id === id);
  if (!p) return;
  const catInfo = categories.find(c => c.id === p.category) || {icon:'✦'};
  const stars = '★'.repeat(Math.floor(p.rating)) + '☆'.repeat(5 - Math.floor(p.rating));
  const isFav = favorites.includes(p.id);
  const provReviews = userReviews.filter(r => r.provider === p.name);

  document.getElementById('detailHeader').innerHTML = `
    <div style="display:flex;align-items:center;gap:1rem">
      <div style="width:60px;height:60px;border-radius:50%;background:${p.color};display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:1.4rem">${p.name[0]}</div>
      <div>
        <h2 style="font-size:1.4rem">${p.name} ${p.verified ? '<span style="color:var(--sage);font-size:0.8rem">✓ Vérifié</span>' : ''}</h2>
        <p>${catInfo.icon} ${p.category} · 📍 ${p.city}</p>
      </div>
    </div>`;

  document.getElementById('detailBody').innerHTML = `
    <div style="display:flex;gap:1.5rem;margin-bottom:1.5rem;flex-wrap:wrap">
      <div style="text-align:center;flex:1;background:var(--cream);padding:1rem;border-radius:var(--radius-sm)">
        <div style="font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:var(--amber)">${p.rating}</div>
        <div style="color:var(--amber)">${stars}</div>
        <div style="font-size:0.8rem;color:var(--muted)">${p.reviews} avis</div>
      </div>
      <div style="text-align:center;flex:1;background:var(--cream);padding:1rem;border-radius:var(--radius-sm)">
        <div style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--forest)">${p.price}</div>
        <div style="font-size:0.8rem;color:var(--muted)">Tarif</div>
      </div>
      <div style="text-align:center;flex:1;background:var(--cream);padding:1rem;border-radius:var(--radius-sm)">
        <div style="font-size:1.5rem">${p.available ? '🟢' : '🔴'}</div>
        <div style="font-size:0.8rem;color:var(--muted)">${p.available ? 'Disponible' : 'Occupé'}</div>
      </div>
    </div>
    <p style="color:var(--muted);line-height:1.7;margin-bottom:1.25rem">${p.description}</p>
    <div style="display:flex;gap:0.4rem;flex-wrap:wrap;margin-bottom:1.5rem">
      ${(p.tags||[]).map(t => `<span class="tag">${t}</span>`).join('')}
    </div>
    ${provReviews.length > 0 ? `
    <h4 style="font-size:0.9rem;font-weight:700;margin-bottom:0.75rem;color:var(--text)">Avis récents (${provReviews.length})</h4>
    <div style="max-height:180px;overflow-y:auto;margin-bottom:1.25rem">
      ${provReviews.slice(-3).reverse().map(r => `
        <div style="background:var(--cream);border-radius:var(--radius-sm);padding:0.9rem;margin-bottom:0.6rem">
          <div style="font-weight:600;font-size:0.88rem">${r.name} <span style="color:var(--amber)">${'★'.repeat(r.stars)}</span></div>
          <div style="font-size:0.85rem;color:var(--muted);margin-top:0.25rem">${r.comment}</div>
        </div>
      `).join('')}
    </div>` : ''}
    <div style="display:flex;gap:0.75rem">
      <button class="btn-book" style="flex:2" onclick="closeModal('detail');openBookingModal('${p.name}',${p.id})">📅 Réserver</button>
      <button class="btn-book" style="flex:1;background:var(--amber)" onclick="closeModal('detail');openReviewModal('${p.name}')">⭐ Avis</button>
      <button class="btn-fav ${isFav ? 'faved' : ''}" onclick="toggleFavFromDetail(${p.id},this)">${isFav ? '❤️' : '🤍'}</button>
    </div>`;

  openModal('detail');
}

function toggleFavFromDetail(id, btn) {
  if (favorites.includes(id)) {
    favorites = favorites.filter(f => f !== id);
    btn.classList.remove('faved'); btn.textContent = '🤍';
  } else {
    favorites.push(id);
    btn.classList.add('faved'); btn.textContent = '❤️';
  }
  localStorage.setItem('sl_favs', JSON.stringify(favorites));
  const cardBtn = document.querySelector(`#card-${id} .btn-fav`);
  if (cardBtn) { cardBtn.classList.toggle('faved', favorites.includes(id)); cardBtn.textContent = favorites.includes(id) ? '❤️' : '🤍'; }
  showToast(favorites.includes(id) ? '❤️ Ajouté aux favoris !' : '❤️ Retiré des favoris');
}

// ===== REVIEW MODAL =====
function openReviewModal(name) {
  document.getElementById('selectedReviewProvider').value = name;
  document.getElementById('reviewSubtitle').textContent = `Évaluez ${name}`;
  selectedStars = 0; updateStars();
  openModal('review');
}

function setStars(n) {
  selectedStars = n;
  document.getElementById('starsInput').value = n;
  updateStars();
}

function updateStars() {
  document.querySelectorAll('#starRating span').forEach((s, i) => {
    s.classList.toggle('lit', i < selectedStars);
  });
}

function submitReview(e) {
  e.preventDefault();
  if (selectedStars === 0) { showToast('⭐ Choisissez une note !'); return; }
  const fd = new FormData(e.target);
  const review = {
    provider: document.getElementById('selectedReviewProvider').value,
    name: fd.get('reviewName'),
    stars: selectedStars,
    comment: fd.get('comment'),
    date: new Date().toLocaleDateString('fr-FR')
  };
  userReviews.push(review);
  localStorage.setItem('sl_reviews', JSON.stringify(userReviews));

  document.getElementById('reviewForm').style.display = 'none';
  document.getElementById('reviewSuccessBox').style.display = 'block';
  showToast('⭐ Avis publié, merci !');
  setTimeout(() => closeModal('review'), 2500);
}

// ===== BOOKING SUBMIT =====
function submitBooking(e) {
  e.preventDefault();
  const fd = new FormData(e.target);
  const booking = {
    id: Date.now(),
    provider: document.getElementById('selectedProvider').value,
    name: fd.get('name'),
    phone: fd.get('phone'),
    email: fd.get('email'),
    date: fd.get('date'),
    time: fd.get('time'),
    address: fd.get('address'),
    details: fd.get('details'),
    createdAt: new Date().toISOString()
  };
  userBookings.push(booking);
  localStorage.setItem('sl_bookings', JSON.stringify(userBookings));

  document.getElementById('bookingForm').style.display = 'none';
  document.getElementById('successBox').style.display = 'block';
  showToast('✅ Réservation confirmée !');
  setTimeout(() => closeModal('booking'), 3000);
}

// ===== LOGIN/REGISTER =====
function fakeLogin(e) {
  e.preventDefault();
  closeModal('login');
  showToast('👋 Connexion réussie ! Bienvenue.');
}

function fakeRegister(e) {
  e.preventDefault();
  closeModal('login');
  showToast('🎉 Compte créé ! Bienvenue sur ServiLocal.');
}

function submitProvider(e) {
  e.preventDefault();
  const fd = new FormData(e.target);
  const colors = ['#2C5F2D','#7C3AED','#059669','#D97706','#0284C7','#DC2626','#EA580C','#0891B2'];
  const newProv = {
    id: providers.length + 1,
    name: fd.get('prov_name'),
    category: fd.get('prov_cat'),
    city: fd.get('prov_city'),
    rating: 5.0, reviews: 0,
    price: fd.get('prov_price') || 'Sur devis',
    description: fd.get('prov_desc'),
    color: colors[Math.floor(Math.random() * colors.length)],
    verified: false, available: true, badge: 'nouveau', tags: []
  };
  providers.unshift(newProv);

  document.getElementById('registerForm').style.display = 'none';
  document.getElementById('regSuccessBox').style.display = 'block';
  showToast('🚀 Profil créé ! Bienvenue chez ServiLocal.');
  setTimeout(() => { closeModal('register'); filterData(); animateCounters(); renderCategories(); }, 2500);
}

// ===== TABS =====
function switchTab(btn, tabId) {
  document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.tab-content').forEach(tc => tc.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById(tabId).classList.add('active');
}

// ===== TESTIMONIALS =====
function renderTestimonials() {
  const allTestis = [...testimonials, ...userReviews.slice(-3).map(r => ({
    name: r.name, role: 'Client · avis récent', text: r.comment, stars: r.stars, color: '#2C5F2D'
  }))];
  document.getElementById('testiGrid').innerHTML = allTestis.slice(0,6).map(t => `
    <div class="testi-card">
      <div class="testi-stars">${'★'.repeat(t.stars)}${'☆'.repeat(5-t.stars)}</div>
      <div class="testi-quote">"</div>
      <p class="testi-text">${t.text}</p>
      <div class="testi-author">
        <div class="testi-av" style="background:${t.color}">${t.name[0]}</div>
        <div>
          <div class="testi-name">${t.name}</div>
          <div class="testi-role">${t.role}</div>
        </div>
      </div>
    </div>
  `).join('');
}

// ===== TOAST =====
function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3000);
}

// ===== SCROLL =====
function onScroll() {
  const btn = document.getElementById('scrollTopBtn');
  btn.classList.toggle('visible', window.scrollY > 400);
}

// ===== MOBILE NAV =====
function toggleMobileMenu() {
  document.getElementById('mobileNav').classList.toggle('open');
}

// ===== ESC KEY =====
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.overlay.open').forEach(o => {
      const id = o.id.replace('Overlay','');
      closeModal(id);
    });
  }
});

init();
</script>
</body>
</html>