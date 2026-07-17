<?php $pageTitle = 'Pricing — PixelPath Learning'; $active = 'pricing'; include 'partials/header.php'; ?>

  <!-- HERO + BILLING TOGGLE -->
  <section style="padding:80px 56px 40px; text-align:center;">
    <p style="display:inline-flex; align-items:center; gap:8px; border:1px solid rgba(0,44,255,0.32); color:#002AFF; font-family:'Courier Prime',monospace; font-weight:700; font-size:13px; padding:7px 16px; border-radius:100px; letter-spacing:0.04em; margin:0 0 28px;">&#10022; ONE PASS, EVERY CLASS</p>
    <h1 style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:900; font-size:72px; line-height:0.94; letter-spacing:-0.03em; margin:0 auto 22px; max-width:860px;">Pick a plan.<br>Start <span style="color:#002AFF;">making</span>.</h1>
    <p style="font-size:20px; line-height:1.5; color:#4a5170; max-width:560px; margin:0 auto 40px;">Every plan starts with a free 7-day trial. No card to begin, cancel in two clicks.</p>

    <div style="display:inline-flex; align-items:center; gap:6px; background:rgba(20,35,65,0.04); border:1px solid rgba(20,35,65,0.12); border-radius:100px; padding:6px;">
      <button type="button" id="bill-monthly" style="border:none; background:transparent; cursor:pointer; font-family:'Archivo',sans-serif; font-weight:700; font-size:15px; padding:10px 22px; border-radius:100px; color:#565d7d; transition:all 150ms ease;">Monthly</button>
      <button type="button" id="bill-annual" style="border:none; cursor:pointer; font-family:'Archivo',sans-serif; font-weight:700; font-size:15px; padding:10px 22px; border-radius:100px; background:#fff; color:#211556; transition:all 150ms ease;">Annual <span style="font-weight:800; color:#002AFF;">−20%</span></button>
    </div>
  </section>

  <!-- PRICING CARDS -->
  <section style="padding:16px 56px 40px; display:grid; grid-template-columns:repeat(3,1fr); gap:22px; align-items:stretch;">
<?php
  $plans = [
    ["eyebrow"=>"EXPLORER","name"=>"Explorer","accent"=>"#49C2FF","featured"=>false,
     "tagline"=>"For dipping a toe in. A rotating set of free classes, on the house.",
     "monthly"=>0,"annual"=>0,"perSuffix"=>"","cta"=>"Start exploring",
     "features"=>["Access to 12 rotating free classes","On-demand lessons","Community project gallery","Mobile & desktop"]],
    ["eyebrow"=>"MAKER","name"=>"Maker","accent"=>"#002AFF","featured"=>true,
     "tagline"=>"For people making things. The full library, live workshops, the works.",
     "monthly"=>24,"annual"=>19,"perSuffix"=>"","cta"=>"Start 7-day free trial",
     "features"=>["Everything in Explorer","All 180+ classes, unlimited","Live workshops & feedback","Downloadable project files","Shareable certificates","Offline downloads"]],
    ["eyebrow"=>"STUDIO","name"=>"Studio","accent"=>"#49C2FF","featured"=>false,
     "tagline"=>"For teams learning together. Seats, dashboards, and one invoice.",
     "monthly"=>20,"annual"=>16,"perSuffix"=>" / seat","cta"=>"Talk to us",
     "features"=>["Everything in Maker","5+ seats, one invoice","Team progress dashboards","Assigned learning paths","Priority support","Dedicated success manager"]]
  ];
  foreach ($plans as $p):
    $cardStyle = $p['featured']
      ? "position:relative; display:flex; flex-direction:column; border:2px solid #FC7950; border-radius:22px; padding:34px; background:rgba(252,121,80,0.06); box-shadow:0 20px 50px rgba(0,0,0,0.12);"
      : "position:relative; display:flex; flex-direction:column; border:1px solid rgba(20,35,65,0.12); border-radius:22px; padding:34px; background:rgba(20,35,65,0.03);";
    $ctaStyle = $p['featured']
      ? "display:block; text-align:center; background:#FC7950; color:#fff; font-weight:800; font-size:16px; padding:15px 22px; border-radius:100px;"
      : "display:block; text-align:center; background:rgba(20,35,65,0.05); border:1px solid rgba(255,255,255,0.2); color:#211556; font-weight:700; font-size:16px; padding:15px 22px; border-radius:100px;";
?>
    <div style="<?php echo $cardStyle; ?>">
<?php if ($p['featured']): ?>
      <div style="position:absolute; top:20px; right:20px; background:#FC7950; color:#fff; font-family:'Courier Prime',monospace; font-weight:700; font-size:12px; letter-spacing:0.05em; padding:5px 12px; border-radius:100px;">MOST POPULAR</div>
<?php endif; ?>
      <div style="font-family:'Courier Prime',monospace; font-size:13px; font-weight:700; letter-spacing:0.08em; color:<?php echo $p['accent']; ?>; margin-bottom:14px;"><?php echo $p['eyebrow']; ?></div>
      <h3 style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:900; font-size:30px; letter-spacing:-0.02em; margin:0 0 10px; color:#211556;"><?php echo $p['name']; ?></h3>
      <p style="font-size:15px; line-height:1.5; color:#3a4066; margin-bottom:26px; min-height:44px;"><?php echo htmlspecialchars($p['tagline']); ?></p>
      <div style="display:flex; align-items:baseline; gap:6px; margin-bottom:6px;">
        <span class="plan-price" data-monthly="<?php echo $p['monthly']; ?>" data-annual="<?php echo $p['annual']; ?>" style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:900; font-size:52px; line-height:1; color:#211556;"><?php echo $p['annual'] === 0 ? 'Free' : '$'.$p['annual']; ?></span>
        <span class="plan-per" data-suffix="<?php echo htmlspecialchars($p['perSuffix']); ?>" style="font-size:16px; color:#3a4066;"><?php echo $p['annual'] === 0 ? 'forever' : '/mo'.$p['perSuffix']; ?></span>
      </div>
      <p class="plan-note" style="font-size:13px; color:#565d7d; margin-bottom:26px; min-height:18px;"><?php echo $p['annual'] === 0 ? '' : 'billed annually'; ?></p>
      <a href="#" style="<?php echo $ctaStyle; ?>"><?php echo $p['cta']; ?></a>
      <div style="border-top:1px solid rgba(20,35,65,0.12); margin:28px 0 22px;"></div>
      <div style="display:flex; flex-direction:column; gap:14px;">
<?php foreach ($p['features'] as $feat): ?>
        <div style="display:flex; align-items:flex-start; gap:11px; font-size:15px; line-height:1.4; color:#2b3255;">
          <span style="color:<?php echo $p['accent']; ?>; font-weight:800; flex-shrink:0; font-size:16px;">&#10003;</span>
          <span><?php echo htmlspecialchars($feat); ?></span>
        </div>
<?php endforeach; ?>
      </div>
    </div>
<?php endforeach; ?>
  </section>

  <!-- TEAMS BANNER -->
  <section style="margin:24px 56px 24px; background:rgba(20,35,65,0.03); border:1px solid rgba(20,35,65,0.12); border-radius:20px; padding:34px 40px; display:flex; align-items:center; justify-content:space-between; gap:32px; flex-wrap:wrap;">
    <div>
      <h3 style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:800; font-size:26px; letter-spacing:-0.02em; margin:0 0 6px; color:#211556;">Learning as a team?</h3>
      <p style="font-size:16px; color:#4a5170; margin:0; max-width:520px;">Seats for 5+ makers, shared progress dashboards, and volume pricing. We'll build a plan around your studio.</p>
    </div>
    <a href="#" style="border:2px solid rgba(20,35,65,0.22); color:#211556; font-weight:700; font-size:16px; padding:14px 28px; border-radius:100px; white-space:nowrap;">Talk to us →</a>
  </section>

  <!-- COMPARE TABLE -->
  <section style="padding:56px 56px 30px;">
    <h2 style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:800; font-size:40px; letter-spacing:-0.02em; margin:0 0 6px;">Compare the plans</h2>
    <p style="font-size:18px; color:#565d7d; margin:0 0 36px;">Everything you get, side by side.</p>
    <div style="border-top:2px solid #002AFF;">
      <div style="display:grid; grid-template-columns:1.6fr 1fr 1fr 1fr; padding:18px 0; border-bottom:1px solid rgba(20,35,65,0.12); font-family:'Courier Prime',monospace; font-size:13px; letter-spacing:0.05em; color:#565d7d;">
        <span></span>
        <span style="text-align:center;">EXPLORER</span>
        <span style="text-align:center; color:#002AFF;">MAKER</span>
        <span style="text-align:center;">STUDIO</span>
      </div>
<?php
  $rows = [
    ["Free rotating classes","12","180+","180+"],
    ["Live workshops","—","Unlimited","Unlimited"],
    ["Project files & downloads","—","✓","✓"],
    ["Certificates","—","✓","✓"],
    ["Team dashboards","—","—","✓"],
    ["Assigned learning paths","—","—","✓"],
    ["Support","Community","Priority","Dedicated"]
  ];
  foreach ($rows as $r): ?>
      <div style="display:grid; grid-template-columns:1.6fr 1fr 1fr 1fr; padding:16px 0; border-bottom:1px solid rgba(20,35,65,0.08); align-items:center;">
        <span style="font-size:16px; font-weight:600; color:#211556;"><?php echo htmlspecialchars($r[0]); ?></span>
        <span style="text-align:center; font-size:15px; color:#4a5170;"><?php echo $r[1]; ?></span>
        <span style="text-align:center; font-size:15px; color:#211556; font-weight:700;"><?php echo $r[2]; ?></span>
        <span style="text-align:center; font-size:15px; color:#4a5170;"><?php echo $r[3]; ?></span>
      </div>
<?php endforeach; ?>
    </div>
  </section>

  <!-- FAQ -->
  <section style="padding:56px 56px; display:grid; grid-template-columns:0.8fr 1.2fr; gap:48px; align-items:start;">
    <div>
      <h2 style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:800; font-size:40px; letter-spacing:-0.02em; margin:0 0 14px;">Pricing questions.</h2>
      <p style="font-size:17px; color:#565d7d; line-height:1.5;">Anything else? <a href="#" style="color:#002AFF; font-weight:700; text-decoration:underline;">Chat with the team</a> — real humans, quick replies.</p>
    </div>
    <div>
<?php
  $faqs = [
    ["Can I switch plans later?","Anytime. Upgrade, downgrade, or cancel from your account settings — changes take effect at your next billing date, and we'll never charge you a fee to move."],
    ["How does the free trial work?","Every paid plan starts with 7 days free and no card required to begin. Poke around the whole library, and you'll only be billed if you decide to keep going."],
    ["What's the difference between monthly and annual?","Same access, different rhythm. Annual is billed once a year and works out about 20% cheaper than paying month to month."],
    ["Do you offer student or nonprofit discounts?","We do. Reach out with proof of status and we'll set you up with a reduced rate on any individual plan."],
    ["Can I get a refund?","If you're within 14 days of a charge and it isn't working out, email us and we'll refund it — no forms, no hoops."]
  ];
  foreach ($faqs as $f): ?>
      <details class="faq-item" style="border-top:1px solid rgba(20,35,65,0.12);">
        <summary style="display:flex; align-items:center; justify-content:space-between; gap:20px; padding:22px 0; cursor:pointer; list-style:none;">
          <span style="font-size:19px; font-weight:700; letter-spacing:-0.01em; color:#211556;"><?php echo htmlspecialchars($f[0]); ?></span>
          <span class="faq-sign" style="font-family:'Courier Prime',monospace; font-size:22px; font-weight:700; color:#002AFF; flex-shrink:0;"></span>
        </summary>
        <p style="font-size:16px; line-height:1.55; color:#4a5170; margin:0 0 22px; max-width:640px;"><?php echo htmlspecialchars($f[1]); ?></p>
      </details>
<?php endforeach; ?>
    </div>
  </section>

  <!-- CTA -->
  <section style="margin:0 56px 64px; background:#002AFF; border-radius:24px; padding:60px; color:#fff; text-align:center; position:relative; overflow:hidden;">
    <div style="position:relative; z-index:1; max-width:620px; margin:0 auto;">
      <h2 style="font-family:'Archivo Expanded','Archivo',sans-serif; font-weight:900; font-size:50px; line-height:0.98; letter-spacing:-0.02em; margin:0 0 16px;">Try it free for 7 days.</h2>
      <p style="font-size:18px; color:#D5DEFF; line-height:1.5; margin:0 0 28px;">Pick any plan, poke around the whole library, and only pay if it's working for you.</p>
      <form action="#" method="post" style="display:flex; gap:10px; max-width:480px; margin:0 auto; background:#fff; border-radius:12px; padding:8px;">
        <input type="email" name="email" placeholder="you@studio.com" style="flex:1; border:none; padding:12px 14px; font-size:16px; font-family:'Archivo',sans-serif; outline:none; color:#211556;">
        <button type="submit" style="background:#FC7950; color:#fff; border:none; font-family:'Archivo',sans-serif; font-weight:800; font-size:16px; padding:12px 22px; border-radius:8px; cursor:pointer; white-space:nowrap;">Start free →</button>
      </form>
      <p style="font-size:12px; color:#B9C5FF; margin-top:14px;">No card required to start.</p>
    </div>
    <div style="position:absolute; left:-50px; bottom:-50px; width:200px; height:200px; background:#D2FF6A; border-radius:50%; opacity:0.25;"></div>
    <div style="position:absolute; right:-40px; top:-40px; width:170px; height:170px; background:#D9B6FD; border-radius:50%; opacity:0.3;"></div>
  </section>

  <style>
    .faq-item summary::-webkit-details-marker { display:none; }
    .faq-item .faq-sign::after { content:"+"; }
    .faq-item[open] .faq-sign::after { content:"\2212"; }
  </style>

  <script>
    (function () {
      var monthlyBtn = document.getElementById('bill-monthly');
      var annualBtn = document.getElementById('bill-annual');
      var onStyle = "border:none; cursor:pointer; font-family:'Archivo',sans-serif; font-weight:700; font-size:15px; padding:10px 22px; border-radius:100px; background:#fff; color:#211556; transition:all 150ms ease;";
      var offStyle = "border:none; background:transparent; cursor:pointer; font-family:'Archivo',sans-serif; font-weight:700; font-size:15px; padding:10px 22px; border-radius:100px; color:#565d7d; transition:all 150ms ease;";

      function render(annual) {
        monthlyBtn.setAttribute('style', annual ? offStyle : onStyle);
        annualBtn.innerHTML = 'Annual <span style="font-weight:800; color:#002AFF;">−20%</span>';
        annualBtn.setAttribute('style', annual ? onStyle : offStyle);
        document.querySelectorAll('.plan-price').forEach(function (el) {
          var amt = annual ? +el.getAttribute('data-annual') : +el.getAttribute('data-monthly');
          var per = el.parentElement.querySelector('.plan-per');
          var note = el.parentElement.parentElement.querySelector('.plan-note');
          if (amt === 0) {
            el.textContent = 'Free';
            per.textContent = 'forever';
            note.textContent = '';
          } else {
            el.textContent = '$' + amt;
            per.textContent = '/mo' + (per.getAttribute('data-suffix') || '');
            note.textContent = annual ? 'billed annually' : 'billed monthly';
          }
        });
      }
      monthlyBtn.addEventListener('click', function () { render(false); });
      annualBtn.addEventListener('click', function () { render(true); });
      render(true);
    })();
  </script>

<?php include 'partials/footer.php'; ?>
