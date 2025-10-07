<!doctype html>
<html lang="mn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Монголын үндэсний хэв маяг — 3 хуудастай сайт</title>
<meta name="description" content="Монголын үндэсний хувцас, түүх, загварын жишээнүүд (зөвхөн HTML & CSS).">


<!-- Энгийн, нэг файлд гурван 'хуудас' — :target CSS selector ашиглана. -->
<style>
:root{
--bg:#fffdf8;
--accent:#b22234; /* баруун монгол улаан */
--accent2:#0b3d91; /* харгалзах хар ногоон/хөх */
--muted:#6b6b6b;
--card:#fff;
--maxw:1100px;
--radius:14px;
font-family: "Noto Sans", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
}


*{box-sizing:border-box}
html,body{height:100%;margin:0;background:var(--bg);color:#111}
a{color:inherit;text-decoration:none}


header{
background:linear-gradient(90deg,var(--accent) 0%, #ef6f6f 50%);
color:white;padding:18px 24px;position:sticky;top:0;z-index:40;backdrop-filter:blur(4px);
}
.container{max-width:var(--maxw);margin:0 auto}
.brand{display:flex;gap:14px;align-items:center}
.logo{width:56px;height:56px;border-radius:10px;background:linear-gradient(180deg,#fff6f6 0,#fee);display:grid;place-content:center;font-weight:700;color:var(--accent);box-shadow:0 2px 8px rgba(0,0,0,.08)}
nav{margin-left:auto}
.navlinks{display:flex;gap:12px;align-items:center}
.navlinks a{padding:8px 12px;border-radius:8px;font-weight:600}
.navlinks a:hover{background:rgba(255,255,255,0.12)}


/* Layout */
main{padding:36px 16px}
.card{background:var(--card);border-radius:var(--radius);box-shadow:0 6px 18px rgba(16,24,40,.06);padding:22px;margin-bottom:20px}


/* Mimic separate pages using sections and :target */
section{display:none;min-height:60vh}
/* default: show #home when no hash */
:root: { }
/* Show home by default */
section#home{display:block}
/* When a target exists, hide all then show the target */
:target{display:block}
/* make sure nav links to the target also highlight */


/* Hero */
.hero{display:grid;grid-template-columns:1fr 420px;gap:28px;align-items:center}
.hero h1{margin:0;font-size:clamp(28px,4vw,44px);line-height:1.02}
.hero p{color:var(--muted);margin-top:12px}
.deel-card{border-left:6px solid var(--accent);padding:16px;border-radius:10px;background:linear-gradient(180deg,#fff 0,#fffaf5 100%)}


/* Gallery grid */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px}
.thumb{height:140px;border-radius:10px;display:flex;align-items:flex-end;padding:12px;background:#eee;box-shadow:inset 0 -20px 40px rgba(0,0,0,.06);font-weight:700}


/* Footer */
footer{padding:18px 0;color:var(--muted);font-size:14px;text-align:center}


/* Responsive */
@media (max-width:880px){
.hero{grid-template-columns:1fr}
.logo{width:48px;height:48px}
.navlinks{gap:8px}
section#home{display:block}
}


/* Tiny decorative traditional pattern using CSS (simple) */
.pattern{width:40px;height:40px;border-radius:6px;background:repeating-linear-gradient(45deg, rgba(0,0,0,0.03) 0 6px, transparent 6px 12px);display:inline-block}


/* Accessibility focus */
a:focus{outline:3px dashed rgba(11,61,145,.3);outline-offset:4px}


</style>
</head>
<body>
<header>
<div class="container" style="display:flex;align-items:center">
</html>