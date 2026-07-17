<?php $pageTitle = 'Log in — PixelPath Learning'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&family=Archivo+Expanded:wght@700;800;900&family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    html, body { margin: 0; }
    body { background:#FFFFFF; color:#211556; font-family:'Archivo',sans-serif; }
    a { text-decoration:none; color:inherit; }
    a:hover { opacity:0.85; }
    .pp-frame p { margin:0; }
    .pp-in::placeholder { color:#6b7194; }
    .pp-in:focus { border-color:#D2FF6A !important; }
    .brand-logo img { height:30px; width:auto; display:block; }
  </style>
</head>
<body>
<div class="pp-frame" style="width:100%; max-width:1440px; margin:0 auto; background:#FFFFFF; overflow:hidden; display:grid; grid-template-columns:1.05fr 0.95fr; min-height:820px;">

  <!-- FORM COLUMN -->
  <div style="padding:48px 72px; display:flex; flex-direction:column;">
    <a class="brand-logo" href="index.php" style="margin-bottom:auto;">
      <img src="assets/pixelpath-logo.png" alt="PixelPath Learning" width="183" height="30">
    </a>

    <div style="max-width:400px; width:100%; margin:40px 0;">
      <h1 style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:900; font-size:44px; line-height:0.98; letter-spacing:-0.02em; margin:0 0 10px;">Welcome back.</h1>
      <p style="font-size:16px; color:#565d7d; margin:0 0 32px;">Log in to pick up where you left off.</p>

      <form action="#" method="post" style="display:flex; flex-direction:column; gap:18px;">
        <label style="display:flex; flex-direction:column; gap:8px;">
          <span style="font-size:14px; font-weight:600; color:#3a4066;">Email</span>
          <input class="pp-in" type="email" name="email" placeholder="you@studio.com" style="background:rgba(20,35,65,0.04); border:1px solid rgba(20,35,65,0.16); border-radius:12px; padding:14px 16px; font-size:16px; font-family:'Archivo',sans-serif; color:#211556; outline:none;">
        </label>
        <label style="display:flex; flex-direction:column; gap:8px;">
          <div style="display:flex; align-items:center; justify-content:space-between;">
            <span style="font-size:14px; font-weight:600; color:#3a4066;">Password</span>
            <a href="#" style="font-size:13px; font-weight:700; color:#002AFF;">Forgot?</a>
          </div>
          <div style="position:relative; display:flex; align-items:center;">
            <input id="pw" class="pp-in" type="password" name="password" placeholder="••••••••" style="flex:1; background:rgba(20,35,65,0.04); border:1px solid rgba(20,35,65,0.16); border-radius:12px; padding:14px 56px 14px 16px; font-size:16px; font-family:'Archivo',sans-serif; color:#211556; outline:none;">
            <button type="button" id="pw-toggle" style="position:absolute; right:8px; background:transparent; border:none; color:#565d7d; font-family:'Courier Prime',monospace; font-size:12px; font-weight:700; letter-spacing:0.04em; cursor:pointer; padding:8px 10px;">SHOW</button>
          </div>
        </label>

        <button type="submit" style="background:#FC7950; color:#fff; border:none; font-family:'Archivo',sans-serif; font-weight:800; font-size:16px; padding:15px; border-radius:100px; cursor:pointer; margin-top:6px;">Log in →</button>
      </form>

      <div style="display:flex; align-items:center; gap:14px; margin:26px 0; color:#6b7194; font-size:13px;">
        <span style="flex:1; height:1px; background:rgba(20,35,65,0.12);"></span>
        <span style="font-family:'Courier Prime',monospace;">OR</span>
        <span style="flex:1; height:1px; background:rgba(20,35,65,0.12);"></span>
      </div>

      <div style="display:flex; flex-direction:column; gap:12px;">
        <button type="button" style="display:flex; align-items:center; justify-content:center; gap:10px; background:rgba(20,35,65,0.04); border:1px solid rgba(20,35,65,0.16); border-radius:100px; padding:13px; font-size:15px; font-weight:700; font-family:'Archivo',sans-serif; color:#211556; cursor:pointer;">
          <svg width="18" height="18" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3c-1.6 4.7-6.1 8-11.3 8-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.6 4.1 29.6 2 24 2 12.9 2 4 10.9 4 22s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.3-.4-3.5z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.6 4.1 29.6 2 24 2 16.3 2 9.7 6.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 42c5.5 0 10.5-2.1 14.3-5.6l-6.6-5.6C29.7 32.5 26.9 34 24 34c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.6 37.6 16.2 42 24 42z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4 5.6l6.6 5.6C41.9 36.1 44 30.5 44 22c0-1.3-.1-2.3-.4-3.5z"/></svg>
          Continue with Google
        </button>
        <button type="button" style="display:flex; align-items:center; justify-content:center; gap:10px; background:rgba(20,35,65,0.04); border:1px solid rgba(20,35,65,0.16); border-radius:100px; padding:13px; font-size:15px; font-weight:700; font-family:'Archivo',sans-serif; color:#211556; cursor:pointer;">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="#211556"><path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03-.01-.06-.04-.22-.04-.39 0-1.15.572-2.27 1.206-2.98.804-.94 2.142-1.64 3.248-1.68.03.13.05.28.05.43zm4.565 15.71c-.03.07-.463 1.58-1.518 3.12-.945 1.34-1.94 2.71-3.43 2.71-1.517 0-1.9-.88-3.63-.88-1.698 0-2.302.91-3.67.91-1.377 0-2.332-1.26-3.428-2.8-1.287-1.82-2.323-4.63-2.323-7.28 0-4.28 2.797-6.55 5.552-6.55 1.448 0 2.675.95 3.6.95.865 0 2.222-1.01 3.902-1.01.613 0 2.886.06 4.374 2.19-.13.09-2.383 1.37-2.383 4.19 0 3.26 2.854 4.42 2.955 4.45z"/></svg>
          Continue with Apple
        </button>
      </div>
    </div>

    <p style="font-size:15px; color:#565d7d; margin-top:auto;">New to PixelPath? <a href="pricing.php" style="color:#002AFF; font-weight:700;">Create an account</a></p>
  </div>

  <!-- VISUAL COLUMN -->
  <div style="position:relative; overflow:hidden; background:#002AFF; padding:56px; display:flex; flex-direction:column; justify-content:flex-end;">
    <div style="position:absolute; top:-60px; right:-60px; width:260px; height:260px; border-radius:50%; background:#D2FF6A; opacity:0.85;"></div>
    <div style="position:absolute; top:120px; left:-50px; width:150px; height:150px; background:#FF4242; transform:rotate(18deg);"></div>
    <div style="position:absolute; top:280px; right:80px; width:120px; height:120px; border-radius:50%; background:#D9B6FD;"></div>
    <div style="position:absolute; top:56px; left:56px; font-family:'Courier Prime',monospace; font-size:14px; font-weight:700; letter-spacing:0.14em; color:rgba(255,255,255,0.9);">PIXELPATH LEARNING</div>
    <div style="position:relative; z-index:1;">
      <div style="font-family:'Courier Prime',monospace; font-size:14px; letter-spacing:0.06em; color:#D2FF6A; margin-bottom:16px;">✦ 40,000+ MAKERS INSIDE</div>
      <h2 style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:900; font-size:52px; line-height:0.96; letter-spacing:-0.02em; margin:0 0 18px; color:#fff;">Make something<br>by the weekend.</h2>
      <p style="font-size:17px; line-height:1.5; color:#D5DEFF; max-width:380px;">Pick up your classes, join a live workshop, and keep the streak going.</p>
    </div>
  </div>

</div>

<script>
  (function () {
    var pw = document.getElementById('pw');
    var btn = document.getElementById('pw-toggle');
    btn.addEventListener('click', function () {
      var show = pw.type === 'password';
      pw.type = show ? 'text' : 'password';
      btn.textContent = show ? 'HIDE' : 'SHOW';
    });
  })();
</script>
</body>
</html>
