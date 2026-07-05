<?php
require_once __DIR__.'/inc/config.php';
require_once __DIR__.'/inc/i18n.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';

  
  $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
  $stmt->execute([$email]);
  $u = $stmt->fetch();

  if ($u && password_verify($pass, $u['password_hash'])) {
    $_SESSION['uid']  = $u['id'];
    $_SESSION['name'] = $u['name'];
    $_SESSION['role'] = $u['role'];
    header("Location: /index.php");
    exit;
  } else {
    $err = t('invalid_credentials');
  }
}
?><!doctype html>
<html lang="<?=$lang?>" dir="<?=$dir?>" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=t('app_title')?> | <?=t('signin')?></title>

<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap<?php echo $rtl?'.rtl':''; ?>.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

<style>

.bg-geo{
  position:fixed; inset:0; z-index:-2;
  display:block; pointer-events:none;
  opacity:.9;
}
.bg-geo svg{ width:100%; height:100%; display:block }


:root[data-theme="dark"] .bg-line { stroke: rgba(255,255,255,0.14); }
:root[data-theme="light"] .bg-line { stroke: rgba(12,21,18,0.22); }

.bg-line { fill:none; stroke-width:1; }


.bg-bus  { stroke-width:1.5; }


.flow {
  stroke-dasharray: 8 12;
  animation: dashflow 12s linear infinite;
  filter: drop-shadow(0 0 2px rgba(255,255,255,0.15));
}
@keyframes dashflow {
  0%   { stroke-dashoffset: 0;   opacity:.65; }
  50%  { opacity:.95; }
  100% { stroke-dashoffset: -200; opacity:.65; }
}


.node { fill: transparent; stroke-width:1.2; }
:root[data-theme="dark"] .node { stroke: rgba(255,255,255,0.4); }
:root[data-theme="light"] .node { stroke: rgba(12,21,18,0.45); }

.glow { filter: drop-shadow(0 0 6px rgba(255,255,255,0.25)); }


.bg-wrap, .blob { display:none !important; }




:root{--bg:#0c1512;--panel:#0f1b16;--brand:#137a4d;--brand-2:#18a06b;--line:#1b2a24;--text:#e7f0ec;--muted:#a8b5af;--input:#0a1411}
:root[data-theme="light"]{--bg:#f6fbf8;--panel:#fff;--brand:#18a06b;--brand-2:#1bbf7a;--line:#dfe7e2;--text:#0f1b16;--muted:#66756f;--input:#f2f7f4}
html,body{height:100%} body{margin:0;background:var(--bg);color:var(--text);font-family:"Tajawal","Cairo",system-ui}
.card-glass{background:color-mix(in oklab, var(--panel) 92%, transparent); border:1px solid var(--line); border-radius:18px; box-shadow:0 25px 70px rgba(0,0,0,.28); backdrop-filter: blur(10px)}
.brand-badge{width:64px;height:64px;border-radius:16px;display:grid;place-items:center;background:linear-gradient(135deg,var(--brand),var(--brand-2));color:#fff;box-shadow:0 12px 28px color-mix(in oklab, var(--brand) 35%, transparent)}
.btn-brand{background: linear-gradient(135deg, var(--brand), var(--brand-2)); border:none; color:#fff}
.btn-brand:hover{opacity:.95; color:#fff}
.btn-ghost{background:transparent; border:1px solid var(--line); color:var(--text)}
.form-control,.form-select{background:var(--input); border:1px solid var(--line); color:var(--text)}
.theme-switch{position:fixed; top:16px; <?php echo $rtl?'left':'right'; ?>:16px; z-index:5}
.footer-logos{position:fixed; <?php echo $rtl?'right':'left'; ?>:18px; bottom:18px; display:flex; gap:14px}
.footer-logos .logo{width:100px;height:100px;border-radius:12px;overflow:hidden;border:1px solid var(--line);background:var(--input);display:grid;place-items:center}
.footer-logos .logo img{max-width:95%; max-height:95%}
.bg-wrap{position:fixed; inset:0; z-index:-2;background:radial-gradient(1100px 720px at 80% -10%, color-mix(in oklab, var(--brand) 25%, transparent), transparent 70%), radial-gradient(900px 640px at -10% 110%, color-mix(in oklab, var(--brand-2) 25%, transparent), transparent 70%), linear-gradient(180deg, color-mix(in oklab, var(--bg) 98%, #000 2%), var(--bg))}
.blob{position:absolute; width:520px; height:520px; border-radius:50%; filter: blur(70px); opacity:.35; background: radial-gradient(circle at 30% 30%, color-mix(in oklab, var(--brand-2) 85%, transparent), color-mix(in oklab, var(--brand) 50%, transparent))}
.blob.b2{width:600px; height:600px; <?php echo $rtl?'left:-180px;':'right:-180px;'; ?> top:40%}


.alert {
  background: rgba(180, 0, 0, 0.25) !important; 
  border: 1px solid rgba(255, 0, 0, 0.45) !important; 
  color: #fff !important;
}

.alert i {
  color: #fff !important; 
}

.alert-danger{
  --bs-alert-color: #fff;                         
  --bs-alert-bg: rgba(220, 53, 69, 0.18);         
  --bs-alert-border-color: rgba(220, 53, 69, 0.35); 
}


.alert-warning{
  --bs-alert-color: #fff;
  --bs-alert-bg: rgba(245, 158, 11, 0.18);
  --bs-alert-border-color: rgba(245, 158, 11, 0.35);
}
.alert-success{
  --bs-alert-color: #fff;
  --bs-alert-bg: rgba(34, 197, 94, 0.18);
  --bs-alert-border-color: rgba(34, 197, 94, 0.35);
}


.alert i { color:#fff !important; }
.toast{
  --bs-toast-bg: rgba(255,255,255,0.08);
  --bs-toast-color: #fff;
  --bs-toast-border-color: rgba(255,255,255,0.25);
}

.footer-logos{
  position:fixed;
  bottom:18px;
  <?= $rtl ? 'right:18px;' : 'left:18px;' ?>
  display:flex;
  

}

.footer-logos .logo{
  width:160px;       
  height:160px;
  border-radius:14px;
  overflow:hidden;
  border:1px solid var(--line);
  background:#0a1411;
  display:grid;
  place-items:center;
}


.footer-logos .logo img{
  max-width:90%;
  max-height:110%;
  filter: brightness(0) invert(1) contrast(100%);
}


.logo-fallback{
  color:#fff;
  font-size:.9rem;
}

</style>
</head>
<body>
 
<div class="bg-geo" aria-hidden="true">
  <svg viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice">
    
    <g class="bg-line" opacity="0.5">
      
      <g opacity="0.45">
        <line x1="-200" y1="100" x2="1800" y2="100" class="bg-line"/>
        <line x1="-200" y1="220" x2="1800" y2="220" class="bg-line"/>
        <line x1="-200" y1="340" x2="1800" y2="340" class="bg-line"/>
        <line x1="-200" y1="460" x2="1800" y2="460" class="bg-line"/>
        <line x1="-200" y1="580" x2="1800" y2="580" class="bg-line"/>
        <line x1="-200" y1="700" x2="1800" y2="700" class="bg-line"/>
        <line x1="-200" y1="820" x2="1800" y2="820" class="bg-line"/>
      </g>
     
      <g opacity="0.35">
        <line x1="100" y1="-200" x2="100" y2="1100" class="bg-line"/>
        <line x1="260" y1="-200" x2="260" y2="1100" class="bg-line"/>
        <line x1="420" y1="-200" x2="420" y2="1100" class="bg-line"/>
        <line x1="580" y1="-200" x2="580" y2="1100" class="bg-line"/>
        <line x1="740" y1="-200" x2="740" y2="1100" class="bg-line"/>
        <line x1="900" y1="-200" x2="900" y2="1100" class="bg-line"/>
        <line x1="1060" y1="-200" x2="1060" y2="1100" class="bg-line"/>
        <line x1="1220" y1="-200" x2="1220" y2="1100" class="bg-line"/>
        <line x1="1380" y1="-200" x2="1380" y2="1100" class="bg-line"/>
      </g>
    </g>

   
    <path class="bg-line bg-bus flow" d="M -100,780 C 260,760 420,700 740,720 960,735 1180,790 1700,760" />

  
    <g class="bg-line">
      <path class="flow" d="M 260,760 Q 300,700 360,660 T 460,640" />
      <path class="flow" d="M 580,720 Q 610,670 650,640 T 720,620" />
      <path class="flow" d="M 900,735 Q 940,690 990,660 T 1080,640" />
      <path class="flow" d="M 1180,780 Q 1220,740 1260,710 T 1340,690" />
    </g>

   
    <g>
      <circle cx="360" cy="660" r="8" class="node glow"/>
      <circle cx="460" cy="640" r="6" class="node"/>
      <circle cx="650" cy="640" r="8" class="node glow"/>
      <circle cx="720" cy="620" r="6" class="node"/>
      <circle cx="990" cy="660" r="8" class="node glow"/>
      <circle cx="1080" cy="640" r="6" class="node"/>
      <circle cx="1260" cy="710" r="8" class="node glow"/>
      <circle cx="1340" cy="690" r="6" class="node"/>
    </g>

    
    <g class="bg-line" opacity="0.55">
      <rect x="220" y="600" width="40" height="70" rx="6"/>
      <rect x="620" y="560" width="40" height="60" rx="6"/>
      <rect x="960" y="580" width="46" height="76" rx="6"/>
      <rect x="1240" y="620" width="42" height="66" rx="6"/>
    </g>

   
    <g class="bg-line" opacity="0.8">
     
      <path d="M360,660 v-28" />
      <path d="M360,632 h24" />
      <circle cx="386" cy="632" r="6" />
    
      <path d="M650,640 v-26" />
      <path d="M650,614 h22" />
      <circle cx="674" cy="614" r="5.5" />
     
      <path d="M990,660 v-28" />
      <path d="M990,632 h24" />
      <circle cx="1016" cy="632" r="6" />
      
      <path d="M1260,710 v-26" />
      <path d="M1260,684 h22" />
      <circle cx="1282" cy="684" r="5.5" />
    </g>
  </svg>
</div>

<div class="theme-switch d-flex gap-2">
  <a class="btn btn-ghost btn-sm" href="?lang=<?=$lang==='ar'?'en':'ar'?>"><i class="fa-solid fa-language"></i> <?=t('lang_toggle')?></a>
  <button id="themeBtn" class="btn btn-ghost btn-sm"><i class="fa-solid fa-moon"></i> <span><?=t('theme_dark')?></span></button>
</div>

<div class="bg-wrap">
  <div class="blob" style="<?php echo $rtl?'right:-180px;':'left:-180px;'; ?> top:-120px;"></div>
  <div class="blob b2"></div>
</div>

<div class="container py-5">
  <div class="row justify-content-center align-items-center" style="min-height:90vh;">
    <div class="col-12 col-md-8 col-lg-5" data-aos="zoom-in" data-aos-duration="700">
      <div class="card-glass p-4 p-md-5" id="loginCard">
        <div class="text-center mb-4">
          <div class="brand-badge mx-auto mb-3"><i class="fa-solid fa-lightbulb fa-lg"></i></div>
          <h3 class="m-0"><?=t('app_title')?></h3>
          <div class="text-muted mt-1"><?=t('signin')?></div>
        </div>

        <?php if(isset($err)):?>
          <div class="alert alert-danger py-2"><i class="fa-solid fa-circle-exclamation me-2"></i><?=$err?></div>
        <?php endif;?>

        <form method="post" class="vstack gap-3" id="loginForm">
          <input type="hidden" name="csrf" value="<?=$_SESSION['csrf']?>">
          <div>
            <label class="form-label"><?=t('email')?></label>
            <div class="input-group">
              <span class="input-group-text bg-transparent text-muted"><i class="fa-regular fa-envelope"></i></span>
              <input type="email" class="form-control" name="email" placeholder="admin@example.com" required>
            </div>
          </div>
          <div>
            <label class="form-label"><?=t('password')?></label>
            <div class="input-group">
              <span class="input-group-text bg-transparent text-muted"><i class="fa-solid fa-lock"></i></span>
              <input type="password" class="form-control" name="password" placeholder="••••••••" required>
              <button type="button" class="btn btn-ghost" id="togglePass" title="Show/Hide"><i class="fa-regular fa-eye"></i></button>
            </div>
          </div>
          <button class="btn btn-brand w-100 mt-1" id="submitBtn"><i class="fa-solid fa-right-to-bracket me-1"></i> <?=t('login_btn')?></button>

         
        </form>
      </div>
    </div>
  </div>
</div>


<div class="footer-logos">
  <div class="logo">
    <img src="assets/logo1.png" alt="Logo 1"
         onerror="this.outerHTML='<span class=&quot;logo-fallback&quot;>Logo 1</span>';">
  </div>
  <div class="logo">
    <img src="assets/logo2.png" alt="Logo 2"
         onerror="this.outerHTML='<span class=&quot;logo-fallback&quot;>Logo 2</span>';">
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
AOS.init();


const root=document.documentElement, themeBtn=document.getElementById('themeBtn');
function setTheme(t){
  root.setAttribute('data-theme',t); localStorage.setItem('theme',t);
  themeBtn.querySelector('i').className = (t==='dark') ? 'fa-solid fa-moon' : 'fa-solid fa-sun';
  themeBtn.querySelector('span').textContent = (t==='dark') ? '<?=t('theme_dark')?>' : '<?=t('theme_light')?>';
}
setTheme(localStorage.getItem('theme')||'dark');
themeBtn.addEventListener('click',()=> setTheme(root.getAttribute('data-theme')==='dark'?'light':'dark'));


const toggle=document.getElementById('togglePass');
toggle.addEventListener('click', ()=>{
  const input=document.querySelector('input[name="password"]');
  const ic=toggle.querySelector('i');
  if(input.type==='password'){ input.type='text'; ic.classList.replace('fa-eye','fa-eye-slash'); }
  else{ input.type='password'; ic.classList.replace('fa-eye-slash','fa-eye'); }
});


const card=document.getElementById('loginCard');
card.addEventListener('mousemove', e=>{
  const r=card.getBoundingClientRect(), cx=r.left+r.width/2, cy=r.top+r.height/2;
  const dx=(e.clientX-cx)/r.width, dy=(e.clientY-cy)/r.height;
  card.style.transform = `perspective(900px) rotateX(${(-dy*6).toFixed(2)}deg) rotateY(${(dx*6).toFixed(2)}deg)`;
});
card.addEventListener('mouseleave', ()=> card.style.transform='none');


gsap.to('.blob', {duration:10, scale:1.08, repeat:-1, yoyo:true, ease:'sine.inOut', stagger:.8});
</script>
</body>
</html>