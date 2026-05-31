<x-filament-panels::page.simple>

<style>
:root{
  --orange:#E87722;
  --orange-l:#F5A24B;
  --navy:#1A2B4A;
}

/* ─── Layout ─── */
.fi-simple-layout{
  background:#142020 !important;
  min-height:100vh;display:flex;
  align-items:center;justify-content:center;
  position:relative;overflow:hidden;
}

/* ─── Main Card ─── */
:where(.dark) .fi-simple-main{
  background:#030808 !important;
  position:relative !important;
  z-index:10 !important;
  border:1px solid rgba(232,119,34,.1) !important;
  border-radius:12px !important;
  width:100% !important;max-width:400px !important;
  padding:2rem !important;
  box-shadow:0 8px 40px rgba(0,0,0,.6),0 0 80px rgba(232,119,34,.03) !important;
}
.fi-simple-main::before,.fi-simple-main::after{display:none !important}

/* ─── Labels ─── */
.fi-fld-label{
  color:#9ab5b5 !important;font-size:.75rem !important;
  font-weight:600 !important;letter-spacing:.02em !important;
}

/* ─── Inputs ─── */
.fi-input-wrp{
  background:#050b0b !important;border:1px solid #1e3030 !important;
  border-radius:8px !important;transition:all .2s;
}
.fi-input-wrp:focus-within{
  border-color:var(--orange) !important;
  box-shadow:0 0 0 3px rgba(232,119,34,.08) !important;
}
.fi-input-wrp input{background:transparent !important;color:#d8e4e4 !important;font-size:.9rem !important}
.fi-input-wrp input::placeholder{color:#6f8585 !important}
.fi-input-wrp .fi-btn-icon{color:#7f9999 !important}
.fi-input-wrp .fi-btn-icon:hover{color:#b6cccc !important}

/* ─── Checkbox ─── */
.fi-checkbox-input{background:#0d1414 !important;border-color:#243434 !important}
.fi-checkbox-label{color:#9ab5b5 !important;font-size:.82rem !important}

/* ─── Submit Button ─── */
.fi-btn[type="submit"]{
  width:100% !important;justify-content:center !important;
  height:44px !important;border-radius:8px !important;border:none !important;
  background:linear-gradient(135deg,var(--orange),#d45f0a) !important;
  color:#fff !important;font-size:.82rem !important;font-weight:600 !important;
  letter-spacing:.04em !important;transition:all .2s !important;
}
.fi-btn[type="submit"]:hover{
  background:linear-gradient(135deg,var(--orange-l),var(--orange)) !important;
  transform:translateY(-1px);
  box-shadow:0 6px 18px rgba(232,119,34,.22) !important;
}
.fi-btn[type="submit"]:active{transform:translateY(0)}

/* ─── Validation ─── */
.fi-validation-msg{border-radius:8px !important;font-size:.8rem !important}

/* ─── Title / Footer ─── */
.login-title{text-align:center;color:#eef4f4;font-size:1.1rem;font-weight:600;margin-bottom:24px}
.login-footer{margin-top:24px;text-align:center;color:#6f8585;font-size:.72rem}

/* ─── Background wrap ─── */
.bg-wrap{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden}

/* Grid */
.bg-grid{
  position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(245,162,75,.06) 1px,transparent 1px),
    linear-gradient(90deg,rgba(212,175,55,.05) 1px,transparent 1px);
  background-size:55px 55px;
}

/* Noise grain */
.bg-noise{
  position:absolute;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.035'/%3E%3C/svg%3E");
  background-size:200px 200px;
}

/* Ambient orbs */
.orb{position:absolute;border-radius:50%;animation:orbDrift var(--dur,10s) ease-in-out infinite alternate}
.o1{width:380px;height:380px;top:-120px;right:8%;background:radial-gradient(circle,rgba(232,119,34,.055) 0%,transparent 70%);--dur:11s}
.o2{width:300px;height:300px;bottom:5%;left:0%;background:radial-gradient(circle,rgba(245,162,75,.04) 0%,transparent 70%);--dur:14s}
.o3{width:220px;height:220px;top:35%;left:45%;background:radial-gradient(circle,rgba(26,43,74,.07) 0%,transparent 70%);--dur:9s}
.o4{width:260px;height:260px;bottom:-60px;right:28%;background:radial-gradient(circle,rgba(232,119,34,.038) 0%,transparent 70%);--dur:13s}
@keyframes orbDrift{
  0%{transform:translate(0,0) scale(1)}
  33%{transform:translate(20px,-30px) scale(1.06)}
  66%{transform:translate(-14px,22px) scale(.94)}
  100%{transform:translate(26px,12px) scale(1.03)}
}

/* Floating CSS shapes */
.geo{position:absolute;pointer-events:none;animation:geoFloat var(--gd,6s) ease-in-out infinite alternate}
@keyframes geoFloat{from{transform:translateY(0) rotate(0deg)}to{transform:translateY(var(--gty,-16px)) rotate(var(--grot,8deg))}}
.geo-hex{width:var(--sz,28px);height:var(--sz,28px);background:var(--orange);opacity:.12;clip-path:polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%)}
.geo-diam{width:var(--sz,20px);height:var(--sz,20px);background:var(--orange-l);opacity:.11;clip-path:polygon(50% 0%,100% 50%,50% 100%,0% 50%)}
.geo-tri{width:var(--sz,24px);height:var(--sz,24px);background:var(--navy);opacity:.17;clip-path:polygon(50% 0%,0% 100%,100% 100%)}
.geo-ring{width:var(--sz,36px);height:var(--sz,36px);border:2px solid var(--orange);opacity:.12;border-radius:50%;background:transparent;animation:ringWiggle var(--gd,4s) ease-in-out infinite !important}
@keyframes ringWiggle{0%,100%{transform:rotate(-8deg) scaleX(1)}25%{transform:rotate(9deg) scaleX(1.07)}50%{transform:rotate(-5deg) scaleX(.93)}75%{transform:rotate(7deg) scaleX(1.04)}}

/* Cross marks */
.cross{position:absolute;color:var(--orange);font-size:13px;font-weight:300;pointer-events:none;opacity:.15;animation:crossPulse var(--cd,3s) ease-in-out infinite}
@keyframes crossPulse{0%,100%{opacity:.1;transform:scale(1)}50%{opacity:.3;transform:scale(1.3)}}

/* SVG shape animations */
@keyframes svgDraw{from{stroke-dashoffset:var(--len,400)}to{stroke-dashoffset:0}}
@keyframes svgFloat{0%{transform:translateY(0) rotate(0deg)}100%{transform:translateY(var(--ty,-18px)) rotate(var(--rot,12deg))}}

/* Snake circles */
.s-dashed{fill:none;stroke-linecap:round;stroke-dasharray:7 11;animation:snakeMove var(--sd,5s) linear infinite}
.s-solid{fill:none;stroke-linecap:round;stroke-dasharray:350 350;stroke-dashoffset:350;animation:snakeDraw var(--sd,7s) ease-in-out infinite alternate}
@keyframes snakeMove{to{stroke-dashoffset:-36}}
@keyframes snakeDraw{to{stroke-dashoffset:0}}

/* Floating dots that rise upward like air bubbles */
.dot{position:absolute;width:var(--ds,4px);height:var(--ds,4px);background:var(--dc,var(--orange));border-radius:50%;pointer-events:none;opacity:0;animation:dotRise var(--dd,6s) ease-out infinite;animation-delay:var(--dl,0s);bottom:var(--db,-20px)}
@keyframes dotRise{
  0%{transform:translateY(0) scale(0.3);opacity:0}
  8%{opacity:.6}
  20%{transform:translateY(0) scale(var(--sc,1))}
  85%{opacity:.4}
  100%{transform:translateY(calc(-100vh - 50px)) scale(var(--sc,1));opacity:0}
}

@media(max-width:640px){
  .fi-simple-main{margin:16px !important;padding:24px !important}
}
</style>

{{-- ═══════════ BACKGROUND ═══════════ --}}
<div class="bg-wrap" id="bgWrap">

  <div class="bg-grid"></div>
  <div class="bg-noise"></div>

  {{-- Ambient orbs --}}
  <div class="orb o1"></div>
  <div class="orb o2"></div>
  <div class="orb o3"></div>
  <div class="orb o4"></div>

  {{-- Floating CSS shapes --}}
  <div class="geo geo-hex" style="--sz:30px;top:9%;left:14%;--gd:7s;--gty:-14px;--grot:10deg"></div>
  <div class="geo geo-hex" style="--sz:22px;top:42%;left:34%;--gd:9s;--gty:-10px;--grot:8deg"></div>
  <div class="geo geo-diam" style="--sz:20px;bottom:30%;left:18%;--gd:6s;--gty:-12px;--grot:-6deg"></div>
  <div class="geo geo-diam" style="--sz:16px;top:20%;right:20%;--gd:8s;--gty:-8px;--grot:12deg"></div>
  <div class="geo geo-tri" style="--sz:26px;bottom:22%;right:14%;--gd:5s;--gty:-10px;--grot:-8deg"></div>
  <div class="geo geo-ring" style="--sz:38px;top:33%;left:5%;--gd:4.5s"></div>
  <div class="geo geo-ring" style="--sz:28px;top:12%;right:4%;--gd:3.8s"></div>

  {{-- Cross marks --}}
  <span class="cross" style="top:21%;left:30%;--cd:3.2s">+</span>
  <span class="cross" style="top:66%;left:54%;--cd:2.8s">+</span>
  <span class="cross" style="top:39%;right:37%;--cd:3.8s;font-size:16px">&times;</span>
  <span class="cross" style="bottom:24%;left:39%;--cd:2.4s;font-size:12px">+</span>
  <span class="cross" style="top:55%;right:10%;--cd:4.1s;font-size:15px">&times;</span>

  {{-- SVG shapes layer --}}
  <svg id="shapesSvg" style="position:absolute;inset:0;width:100%;height:100%;overflow:visible;pointer-events:none" xmlns="http://www.w3.org/2000/svg">
    <g style="opacity:.1">
      <circle class="s-dashed" cx="0" cy="0" r="95" stroke="#E87722" stroke-width="1.5" style="--sd:5s"/>
      <circle class="s-solid"  cx="0" cy="0" r="75" stroke="#F5A24B" stroke-width="1.2" style="--sd:7s"/>
    </g>
    <g id="snakeRight" style="opacity:.08">
      <circle class="s-dashed" cx="0" cy="0" r="80" stroke="#F5A24B" stroke-width="1.5" style="stroke-dasharray:6 10;--sd:4s"/>
      <circle class="s-solid"  cx="0" cy="0" r="60" stroke="#E87722" stroke-width="1"   style="--sd:6s"/>
    </g>
    <polygon id="svgTri1" fill="none" stroke="#E87722" stroke-width="1.4" stroke-linecap="round"
      stroke-dasharray="300" stroke-dashoffset="300"
      style="opacity:.08;animation:svgDraw 9s ease-in-out infinite alternate,svgFloat 7s ease-in-out infinite alternate;--ty:14px;--rot:10deg;--len:300"/>
    <polygon id="svgTri2" fill="none" stroke="#F5A24B" stroke-width="1.2" stroke-linecap="round"
      stroke-dasharray="260" stroke-dashoffset="260"
      style="opacity:.07;animation:svgDraw 7s ease-in-out 2s infinite alternate,svgFloat 6s ease-in-out infinite alternate;--ty:-12px;--rot:-9deg;--len:260"/>
    <polygon id="svgHex1" fill="none" stroke="#F5A24B" stroke-width="1.4" stroke-linecap="round"
      stroke-dasharray="380" stroke-dashoffset="380"
      style="opacity:.08;animation:svgDraw 11s ease-in-out infinite alternate,svgFloat 8s ease-in-out infinite alternate;--ty:-16px;--rot:-11deg;--len:380"/>
    <polygon id="svgHex2" fill="none" stroke="#E87722" stroke-width="1.2" stroke-linecap="round"
      stroke-dasharray="300" stroke-dashoffset="300"
      style="opacity:.07;animation:svgDraw 9s ease-in-out 3s infinite alternate,svgFloat 7s ease-in-out infinite alternate;--ty:11px;--rot:9deg;--len:300"/>
  </svg>

  {{-- Rising dots -- white, orange, golden bubbles --}}
  <div class="dot" style="left:3%;--ds:3px;--dd:11s;--dl:0s;--db:-10px;--dc:#fff;--sc:.9"></div>
  <div class="dot" style="left:9%;--ds:5px;--dd:7s;--dl:2.5s;--db:-50px;--dc:var(--orange);--sc:1.1"></div>
  <div class="dot" style="left:15%;--ds:2px;--dd:13s;--dl:5s;--db:-80px;--dc:#d4af37;--sc:.7"></div>
  <div class="dot" style="left:21%;--ds:6px;--dd:6s;--dl:1s;--db:-30px;--dc:var(--orange-l);--sc:1.2"></div>
  <div class="dot" style="left:27%;--ds:3px;--dd:10s;--dl:7s;--db:-100px;--dc:#fff;--sc:.9"></div>
  <div class="dot" style="left:33%;--ds:4px;--dd:12s;--dl:3.5s;--db:-60px;--dc:#d4af37;--sc:1"></div>
  <div class="dot" style="left:39%;--ds:2px;--dd:8s;--dl:6s;--db:-20px;--dc:var(--orange);--sc:.7"></div>
  <div class="dot" style="left:45%;--ds:5px;--dd:14s;--dl:0.5s;--db:-90px;--dc:#fff;--sc:1.1"></div>
  <div class="dot" style="left:51%;--ds:3px;--dd:7.5s;--dl:4s;--db:-45px;--dc:var(--orange-l);--sc:.8"></div>
  <div class="dot" style="left:57%;--ds:4px;--dd:10.5s;--dl:2s;--db:-110px;--dc:#d4af37;--sc:1"></div>
  <div class="dot" style="left:63%;--ds:6px;--dd:6.5s;--dl:8s;--db:-35px;--dc:var(--orange);--sc:1.3"></div>
  <div class="dot" style="left:69%;--ds:2px;--dd:9s;--dl:3s;--db:-70px;--dc:#fff;--sc:.7"></div>
  <div class="dot" style="left:75%;--ds:5px;--dd:11.5s;--dl:6.5s;--db:-25px;--dc:var(--orange-l);--sc:1.1"></div>
  <div class="dot" style="left:81%;--ds:3px;--dd:8s;--dl:1.5s;--db:-85px;--dc:#d4af37;--sc:.9"></div>
  <div class="dot" style="left:87%;--ds:4px;--dd:13s;--dl:5.5s;--db:-55px;--dc:var(--orange);--sc:1"></div>
  <div class="dot" style="left:93%;--ds:2px;--dd:7s;--dl:9s;--db:-40px;--dc:#fff;--sc:.7"></div>
  <div class="dot" style="left:6%;--ds:4px;--dd:9.5s;--dl:10s;--db:-65px;--dc:#d4af37;--sc:1"></div>
  <div class="dot" style="left:30%;--ds:2px;--dd:6.5s;--dl:11s;--db:-95px;--dc:var(--orange-l);--sc:.7"></div>
  <div class="dot" style="left:54%;--ds:5px;--dd:8.5s;--dl:12s;--db:-75px;--dc:#fff;--sc:1.1"></div>
  <div class="dot" style="left:78%;--ds:3px;--dd:10s;--dl:13s;--db:-15px;--dc:var(--orange);--sc:.9"></div>
</div>

<div class="login-title">Welcome Back</div>

{{ $this->content }}

<div class="login-footer">&copy; {{ date('Y') }} R2 Photography. All rights reserved.</div>

{{-- ═══════════ SVG SHAPE SCRIPT ═══════════ --}}
<script>
(function(){
  function hexPts(cx,cy,r){
    return Array.from({length:6},(_,i)=>{
      var a=Math.PI/180*(60*i-30);
      return (cx+r*Math.cos(a)).toFixed(1)+','+(cy+r*Math.sin(a)).toFixed(1);
    }).join(' ');
  }
  function placeSvgShapes(){
    var W=window.innerWidth,H=window.innerHeight;
    var t1=document.getElementById('svgTri1');
    var t2=document.getElementById('svgTri2');
    var h1=document.getElementById('svgHex1');
    var h2=document.getElementById('svgHex2');
    var sr=document.getElementById('snakeRight');
    if(t1) t1.setAttribute('points',(W*.1)+',60 '+(W*.1+60)+',150 '+(W*.1-60)+',150');
    if(t2) t2.setAttribute('points',(W*.88)+',50 '+(W*.88+50)+',130 '+(W*.88-50)+',130');
    if(h1) h1.setAttribute('points',hexPts(W*.78,H*.1,50)),h1.style.transformOrigin=(W*.78)+'px '+(H*.1)+'px';
    if(h2) h2.setAttribute('points',hexPts(W*.06,H*.58,38)),h2.style.transformOrigin=(W*.06)+'px '+(H*.58)+'px';
    if(sr) sr.setAttribute('transform','translate('+(W+10)+','+(H+10)+')');
  }
  placeSvgShapes();
  window.addEventListener('resize',placeSvgShapes);
})();
</script>
</x-filament-panels::page.simple>
