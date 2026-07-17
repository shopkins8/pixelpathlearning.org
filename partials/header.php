<?php
  /**
   * Shared site header: <head>, base styles, and the primary navigation.
   * Set $pageTitle and $active ('home'|'courses'|'pricing') before including.
   */
  $pageTitle = isset($pageTitle) ? $pageTitle : 'PixelPath Learning';
  $active    = isset($active) ? $active : '';
?>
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
    a:hover { color:#002AFF; }
    .pp-frame p { margin: 0; }

    /* --- Site header / navigation --- */
    .site-header { border-bottom:1px solid rgba(20,35,65,0.10); }
    .nav-inner { display:flex; align-items:center; justify-content:space-between; padding:22px 56px; }
    .site-brand { display:inline-flex; align-items:center; }
    .site-brand:hover { color:inherit; }
    .site-brand img { height:34px; width:auto; display:block; }
    .nav-primary ul { list-style:none; margin:0; padding:0; display:flex; align-items:center; gap:34px; font-size:15px; font-weight:600; }
    .nav-primary a { color:#211556; }
    .nav-primary a.is-active { color:#002AFF; }
    .nav-primary a.nav-login { color:#565d7d; font-weight:500; }
    .nav-primary a.nav-cta { background:#FC7950; color:#fff; padding:11px 22px; border-radius:100px; font-weight:700; white-space:nowrap; }
    .nav-primary a.nav-cta:hover { color:#fff; background:#e8663c; }

    /* --- Site footer --- */
    .site-footer { padding:32px 56px; border-top:1px solid rgba(20,35,65,0.10); font-size:13px; color:#6b7194; }
  </style>
</head>
<body>
<div class="pp-frame" style="width:100%; max-width:1440px; margin:0 auto; background:#FFFFFF; overflow:hidden;">

  <header class="site-header">
    <div class="nav-inner">
      <a class="site-brand" href="index.php">
        <img src="assets/pixelpath-logo.png" alt="PixelPath Learning" width="207" height="34">
      </a>
      <nav class="nav-primary" aria-label="Primary">
        <ul>
          <li><a href="index.php" class="<?php echo $active==='home' ? 'is-active' : ''; ?>">Home</a></li>
          <li><a href="courses.php" class="<?php echo $active==='courses' ? 'is-active' : ''; ?>">Courses</a></li>
          <li><a href="pricing.php" class="<?php echo $active==='pricing' ? 'is-active' : ''; ?>">Pricing</a></li>
          <li><a href="login.php" class="nav-login">Log in</a></li>
          <li><a href="pricing.php" class="nav-cta">Enroll now</a></li>
        </ul>
      </nav>
    </div>
  </header>
