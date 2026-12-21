<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · SIMPANGHAMI</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f5f6ef;color:#132f31;font:16px/1.5 system-ui,sans-serif}
main{width:min(1100px,92%);margin:auto;min-height:100vh;display:grid;align-content:center;padding:30px 0}
section{background:white;display:grid;grid-template-columns:46% 54%;border:1px solid #dce5de;border-radius:26px;overflow:hidden;box-shadow:0 15px 55px #12332b0a}
aside{background:#0b3c39;color:white;padding:44px;display:flex;flex-direction:column;justify-content:space-between}
.brand{font-size:17px;font-weight:800;letter-spacing:.09em}.brand b{color:#d4ff79;font-size:24px;margin-right:7px}
.slogan{font-size:clamp(36px,4vw,55px);line-height:1.07;letter-spacing:-.05em;margin:42px 0 18px;font-weight:750}.slogan span{color:#d4ff79}
aside p{color:#d4e9e3;max-width:330px;margin:0}svg{width:100%;margin:30px 0 0}
article{padding:44px clamp(28px,5vw,76px);align-self:center;min-width:0}
h1{font-size:34px;line-height:1.15;letter-spacing:-.04em;margin:10px 0;overflow-wrap:anywhere}
small{font-size:12px;color:#13695a;font-weight:750;letter-spacing:.12em}
p{color:#48615e;margin:8px 0 24px}label{display:block;font-size:14px;font-weight:650;margin:14px 0 5px}
input,button{font:inherit;width:100%;border-radius:10px;padding:12px 14px;border:1px solid #a8bcb5}
:focus-visible{outline:3px solid #26aa92;outline-offset:3px}button{margin-top:22px;border:0;background:#0b5548;color:white;cursor:pointer;font-weight:700}button:hover{background:#083a32}
a{color:#075f50;font-weight:700}footer{margin-top:19px;text-align:center;font-size:14px}
[role=alert]{background:#fff2ed;color:#962f0d;padding:12px;border-radius:10px}
dl{display:grid;grid-template-columns:1fr auto;gap:14px}dd{font-weight:750}
@media(max-width:740px){main{padding:15px 0}section{grid-template-columns:100%}aside{padding:20px 26px}.slogan,aside p,svg{display:none}article{padding:28px 24px}h1{font-size:29px}}
</style>
</head>
<body>
<main><section>
<aside>
<div class="brand"><b>⑂</b> SIMPANGHAMI</div>
<div><div class="slogan">Pahami<br><span>sebelum<br>memilih.</span></div>
<p>Latih cara memeriksa sumber dan mengambil keputusan lewat simulasi kehidupan kampus.</p></div>
<svg viewBox="0 0 400 174" fill="none" aria-hidden="true">
<g stroke-width="12" stroke-linecap="round">
<path d="M15 94H105C164 94 141 32 209 32H361" stroke="#599285"/>
<path d="M15 94H105C164 94 141 150 209 150H362" stroke="#a4d6c7"/>
<path d="M15 94H362M340 72L362 94L340 116" stroke="#d4ff79"/>
</g>
<g fill="#0b3c39" stroke-width="6"><circle cx="110" cy="94" r="14" stroke="#d4ff79"/><circle cx="362" cy="32" r="12" stroke="#599285"/><circle cx="362" cy="150" r="12" stroke="#a4d6c7"/></g>
</svg>
</aside>
<article>@yield('content')</article>
</section></main>
</body></html>
