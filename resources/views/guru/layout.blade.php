<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul') · Guru Hikayat Puzzle</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Poppins:wght@400;500;600&display=swap">
<style>
:root{--br:#6f4326;--br2:#a0673a;--gold:#f2a81d;--ink:#3b2417;--mu:#8a6a55;--ln:#ead9c0;--ok:#2f9a55;--bad:#c0392b}
*{box-sizing:border-box}
body{margin:0;font-family:Poppins,system-ui,sans-serif;color:var(--ink);line-height:1.55;background:#f7eddf radial-gradient(circle at 10% 0,rgba(242,168,29,.18),transparent 35%),radial-gradient(circle at 100% 100%,rgba(111,67,38,.12),transparent 40%) fixed}
.g,h1,h2{font-family:'Lilita One','Arial Rounded MT Bold',system-ui,sans-serif;font-weight:400;letter-spacing:.4px}
header{position:sticky;top:0;z-index:5;background:linear-gradient(#4a2c18,#3a2214);border-bottom:4px solid var(--gold);color:#ffe3a8;padding:10px 20px;display:flex;align-items:center;gap:16px;flex-wrap:wrap}
.logo{display:flex;align-items:center;gap:10px;font-size:1.35rem;margin-right:auto}
.logo i{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--br2),var(--br));display:grid;place-items:center;border:2px solid var(--gold)}
header a,header button{color:#ffe3a8;background:none;border:0;font:inherit;font-size:.9rem;cursor:pointer;text-decoration:none;padding:6px 12px;border-radius:99px}
header a:hover,header button:hover{background:rgba(255,255,255,.12)}
main{max-width:1040px;margin:26px auto 60px;padding:0 16px}
h1{font-size:2rem;color:var(--br);margin:0 0 14px}
.card{background:#fffaf3;border:1px solid var(--ln);border-radius:20px;padding:18px;margin-bottom:16px;box-shadow:0 6px 18px rgba(80,45,20,.08)}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:16px}
.st{background:linear-gradient(135deg,var(--br),var(--br2));color:#fff;border-radius:18px;padding:14px 16px;box-shadow:0 6px 14px rgba(111,67,38,.3);border-bottom:5px solid rgba(0,0,0,.2)}
.st span{display:block;font-size:.8rem;opacity:.85}.st b{font-family:'Lilita One',system-ui;font-weight:400;font-size:2rem;line-height:1.1}
.st.warn{background:linear-gradient(135deg,#e8901a,#f2a81d);color:#3a1f08}
.bar{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
input,select{padding:9px 14px;border:2px solid var(--ln);border-radius:12px;font:inherit;background:#fff;color:var(--ink)}
input:focus,select:focus{outline:0;border-color:var(--br2)}
.btn{display:inline-block;border:0;border-bottom:4px solid rgba(0,0,0,.25);border-radius:12px;padding:9px 18px;font:inherit;font-weight:600;font-size:.9rem;color:#fff;background:var(--br2);cursor:pointer;text-decoration:none}
.btn.gr{background:#3fa34d}.btn.red{background:#c0392b}.btn:hover{filter:brightness(1.08)}
.tw{overflow-x:auto;border-radius:16px;border:1px solid var(--ln);background:#fff}
table{width:100%;border-collapse:collapse;font-size:.9rem}
th{background:#f3e3cb;text-align:left;padding:11px 12px;font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;color:var(--br)}
td{padding:11px 12px;border-top:1px solid var(--ln)}tbody tr:nth-child(even){background:#fffaf3}tbody tr:hover{background:#fdf0d8}
.pill{display:inline-block;padding:2px 12px;border-radius:99px;font-size:.78rem;font-weight:600}
.pill.ok{background:rgba(47,154,85,.15);color:var(--ok)}.pill.no{background:rgba(242,168,29,.25);color:#9a5b05}
.av{display:inline-grid;place-items:center;width:34px;height:34px;border-radius:50%;background:var(--br2);color:#fff;font-weight:600;margin-right:10px;vertical-align:middle}
.mu{color:var(--mu);font-size:.85rem}.ok{color:var(--ok)}.bad{color:var(--bad)}
@media(max-width:640px){main{margin-top:16px}h1{font-size:1.6rem}}
</style></head><body>
<header><div class="logo g"><i><svg width="22" height="22" viewBox="0 0 24 24" fill="#fffaf3"><path d="M3 3h7a2.5 2.5 0 1 1 4 0h7v7a2.5 2.5 0 1 0 0 4v7H3z"/></svg></i>Hikayat Puzzle · Guru</div>
@if(session('guru'))<a href="/guru">Dashboard</a><a href="/" target="_blank">Buka Game</a>
<form method="post" action="/guru/keluar" style="margin:0">@csrf<button>Keluar</button></form>@else<a href="/">← Kembali ke Awal</a>@endif</header>
<main>@yield('isi')</main></body></html>