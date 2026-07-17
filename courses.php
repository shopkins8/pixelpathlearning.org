<?php $pageTitle = 'Courses — PixelPath Learning'; $active = 'courses'; include 'partials/header.php'; ?>

  <!-- HERO -->
  <section style="padding:72px 56px 40px;">
    <p style="display:inline-flex; align-items:center; gap:8px; border:1px solid rgba(0,44,255,0.32); color:#002AFF; font-family:'Courier Prime',monospace; font-weight:700; font-size:13px; padding:7px 16px; border-radius:100px; letter-spacing:0.04em; margin:0 0 26px;">&#10022; 180+ CLASSES &amp; COUNTING</p>
    <h1 style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:900; font-size:72px; line-height:0.94; letter-spacing:-0.03em; margin:0 0 20px; max-width:900px;">The whole <span style="color:#002AFF;">library</span>.</h1>
    <p style="font-size:20px; line-height:1.5; color:#4a5170; max-width:600px;">Short, hands-on classes across design, motion, photography, and code. Filter by what you want to make next.</p>
  </section>

  <!-- SEARCH + FILTERS -->
  <section style="padding:8px 56px 20px;">
    <div style="display:flex; align-items:center; gap:14px; background:rgba(20,35,65,0.04); border:1px solid rgba(20,35,65,0.14); border-radius:100px; padding:6px 6px 6px 22px; max-width:560px; margin-bottom:26px;">
      <span style="color:#6b7194; font-size:18px;">⌕</span>
      <input id="course-search" type="search" placeholder="Search classes, skills, instructors…" style="flex:1; background:transparent; border:none; outline:none; color:#211556; font-family:'Archivo',sans-serif; font-size:16px; padding:10px 0;">
    </div>
    <div id="filters" style="display:flex; flex-wrap:wrap; gap:10px;">
<?php
  $cats = ["All", "Typography", "Motion", "Branding", "Photography", "UX / UI"];
  foreach ($cats as $i => $cat):
    $on = $i === 0;
    $base = "border:none; cursor:pointer; font-family:'Archivo',sans-serif; font-weight:700; font-size:14px; padding:10px 20px; border-radius:100px; transition:all 150ms ease;";
    $style = $on ? $base."background:#FC7950; color:#fff;" : $base."background:rgba(20,35,65,0.04); color:#3a4066; border:1px solid rgba(20,35,65,0.14);";
?>
      <button type="button" class="filter-btn" data-cat="<?php echo htmlspecialchars($cat); ?>" data-on="<?php echo $on ? '1':'0'; ?>" style="<?php echo $style; ?>"><?php echo htmlspecialchars($cat); ?></button>
<?php endforeach; ?>
    </div>
  </section>

  <!-- RESULT COUNT -->
  <section style="padding:12px 56px 4px;">
    <span id="result-label" style="font-family:'Courier Prime',monospace; font-size:14px; color:#6b7194;"></span>
  </section>

  <!-- COURSE GRID -->
  <section style="padding:16px 56px 40px;">
    <div id="course-grid" style="display:grid; grid-template-columns:repeat(3,1fr); gap:22px;">
<?php
  $courses = [
    ["title"=>"Logo Lab","category"=>"BRANDING","cat"=>"Branding","img"=>"assets/cover-logo-lab.png","blurb"=>"Sketch, refine, and vector marks that survive at every size.","meta"=>"9 lessons · 3 wks","level"=>"Beginner","new"=>false],
    ["title"=>"Frame by Frame","category"=>"MOTION","cat"=>"Motion","img"=>"assets/course-c.jpg","blurb"=>"Bring layouts to life with keyframes, easing, and satisfying loops.","meta"=>"16 lessons · 5 wks","level"=>"Intermediate","new"=>true],
    ["title"=>"Grids Unlocked","category"=>"UX / UI","cat"=>"UX / UI","img"=>"assets/cover-grids.png","blurb"=>"Layout systems for interfaces that feel effortless on any screen.","meta"=>"14 lessons · 4 wks","level"=>"Intermediate","new"=>false],
    ["title"=>"Cameraless","category"=>"PHOTOGRAPHY","cat"=>"Photography","img"=>"assets/cover-cameraless.png","blurb"=>"Make striking images with light, texture, and zero fancy gear.","meta"=>"8 lessons · 3 wks","level"=>"Beginner","new"=>false],
    ["title"=>"Brand New You","category"=>"BRANDING","cat"=>"Branding","img"=>"assets/course-d.jpg","blurb"=>"Build an identity from a scribble to a system that holds together.","meta"=>"10 lessons · 3 wks","level"=>"Beginner","new"=>false],
    ["title"=>"Kinetic Type","category"=>"MOTION","cat"=>"Motion","img"=>"assets/cover-kinetic.png","blurb"=>"Animate words so they move with meaning, not just for show.","meta"=>"11 lessons · 3 wks","level"=>"Advanced","new"=>true],
    ["title"=>"Type That Talks","category"=>"TYPOGRAPHY","cat"=>"Typography","img"=>"assets/course-a.jpg","blurb"=>"Set type with confidence — pairing, rhythm, and hierarchy that reads.","meta"=>"12 lessons · 4 wks","level"=>"Beginner","new"=>true],
    ["title"=>"Colour Stories","category"=>"PHOTOGRAPHY","cat"=>"Photography","img"=>"assets/cover-colour.png","blurb"=>"Direct mood with palettes, grading, and confident colour choices.","meta"=>"10 lessons · 3 wks","level"=>"Intermediate","new"=>false],
    ["title"=>"Prototype Fast","category"=>"UX / UI","cat"=>"UX / UI","img"=>"assets/cover-prototype.png","blurb"=>"Turn ideas into clickable flows before you write a line of code.","meta"=>"13 lessons · 4 wks","level"=>"Beginner","new"=>true]
  ];
  foreach ($courses as $c):
    $search = strtolower($c["title"]." ".$c["category"]." ".$c["blurb"]);
?>
      <a href="#" class="course-card" data-cat="<?php echo htmlspecialchars($c['cat']); ?>" data-search="<?php echo htmlspecialchars($search); ?>" style="display:flex; flex-direction:column; background:rgba(20,35,65,0.03); border:1px solid rgba(20,35,65,0.10); border-radius:18px; overflow:hidden;">
        <div style="aspect-ratio:16/10; overflow:hidden; background:#111; position:relative;">
          <img src="<?php echo $c['img']; ?>" alt="<?php echo htmlspecialchars($c['title']); ?>" style="width:100%; height:100%; object-fit:cover; display:block;">
<?php if ($c['new']): ?>
          <span style="position:absolute; top:12px; left:12px; background:#FF4242; color:#fff; font-family:'Courier Prime',monospace; font-weight:700; font-size:11px; letter-spacing:0.05em; padding:4px 10px; border-radius:100px;">NEW</span>
<?php endif; ?>
        </div>
        <div style="padding:20px; display:flex; flex-direction:column; flex:1;">
          <div style="font-family:'Courier Prime',monospace; font-size:12px; font-weight:700; color:#2229FF; letter-spacing:0.06em; margin-bottom:9px;"><?php echo htmlspecialchars($c['category']); ?></div>
          <h3 style="font-size:20px; font-weight:800; letter-spacing:-0.01em; margin:0 0 8px; color:#211556;"><?php echo htmlspecialchars($c['title']); ?></h3>
          <p style="font-size:14px; line-height:1.5; color:#565d7d; margin:0 0 18px; flex:1;"><?php echo htmlspecialchars($c['blurb']); ?></p>
          <div style="display:flex; align-items:center; justify-content:space-between; font-size:13px; color:#565d7d; border-top:1px solid rgba(20,35,65,0.10); padding-top:14px;">
            <span><?php echo htmlspecialchars($c['meta']); ?></span>
            <span style="color:#002AFF; font-weight:700;"><?php echo htmlspecialchars($c['level']); ?></span>
          </div>
        </div>
      </a>
<?php endforeach; ?>
    </div>
    <div id="course-empty" style="display:none; text-align:center; padding:70px 20px; border:1px dashed rgba(20,35,65,0.16); border-radius:18px;">
      <div style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:900; font-size:34px; color:#211556; margin-bottom:10px;">No classes match.</div>
      <p style="font-size:16px; color:#565d7d;">Try another category or clear your search.</p>
    </div>
  </section>

  <!-- CTA -->
  <section style="margin:20px 56px 64px; background:#002AFF; border-radius:24px; padding:60px; color:#fff; text-align:center; position:relative; overflow:hidden;">
    <div style="position:relative; z-index:1; max-width:620px; margin:0 auto;">
      <h2 style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:900; font-size:50px; line-height:0.98; letter-spacing:-0.02em; margin:0 0 16px;">Can't decide? Start anywhere.</h2>
      <p style="font-size:18px; color:#D5DEFF; line-height:1.5; margin:0 0 28px;">Every class is free for 7 days. Sample a few, keep the ones that click.</p>
      <a href="pricing.php" style="display:inline-block; background:#FC7950; color:#fff; font-weight:800; font-size:17px; padding:16px 32px; border-radius:100px;">See plans &amp; pricing →</a>
    </div>
    <div style="position:absolute; left:-50px; bottom:-50px; width:200px; height:200px; background:#D2FF6A; border-radius:50%; opacity:0.25;"></div>
    <div style="position:absolute; right:-40px; top:-40px; width:170px; height:170px; background:#D9B6FD; border-radius:50%; opacity:0.3;"></div>
  </section>

  <script>
    (function () {
      var buttons = Array.prototype.slice.call(document.querySelectorAll('.filter-btn'));
      var cards = Array.prototype.slice.call(document.querySelectorAll('.course-card'));
      var search = document.getElementById('course-search');
      var label = document.getElementById('result-label');
      var empty = document.getElementById('course-empty');
      var grid = document.getElementById('course-grid');
      var activeCat = 'All';

      var onStyle = "border:none; cursor:pointer; font-family:'Archivo',sans-serif; font-weight:700; font-size:14px; padding:10px 20px; border-radius:100px; transition:all 150ms ease; background:#FC7950; color:#fff;";
      var offStyle = "border:none; cursor:pointer; font-family:'Archivo',sans-serif; font-weight:700; font-size:14px; padding:10px 20px; border-radius:100px; transition:all 150ms ease; background:rgba(20,35,65,0.04); color:#3a4066; border:1px solid rgba(20,35,65,0.14);";

      function apply() {
        var q = (search.value || '').trim().toLowerCase();
        var n = 0;
        cards.forEach(function (card) {
          var catOk = activeCat === 'All' || card.getAttribute('data-cat') === activeCat;
          var qOk = !q || card.getAttribute('data-search').indexOf(q) !== -1;
          var show = catOk && qOk;
          card.style.display = show ? 'flex' : 'none';
          if (show) n++;
        });
        label.textContent = n === 1 ? '1 class' : n + ' classes';
        empty.style.display = n === 0 ? 'block' : 'none';
        grid.style.display = n === 0 ? 'none' : 'grid';
      }

      buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          activeCat = btn.getAttribute('data-cat');
          buttons.forEach(function (b) { b.setAttribute('style', b === btn ? onStyle : offStyle); });
          apply();
        });
      });
      search.addEventListener('input', apply);
      apply();
    })();
  </script>

<?php include 'partials/footer.php'; ?>
