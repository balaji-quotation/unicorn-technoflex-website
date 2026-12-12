<?php
$title = 'Our History | Unicorn Technoflex';
$description = 'Founded in 2012, Unicorn Technoflex has grown from investment casting into an integrated casting, forging and precision machining manufacturing partner in India.';
$canonicalPath = 'company/company-history.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <style>
.history-journey{padding:64px 0}.history-timeline{max-width:960px;margin:32px auto 0;border-left:2px solid #fa8f2f;padding-left:30px}.history-step{position:relative;padding:0 0 30px}.history-step:last-child{padding-bottom:0}.history-step:before{content:"";position:absolute;left:-37px;top:8px;width:12px;height:12px;border-radius:50%;background:#fa8f2f}.history-step h3{font-size:clamp(24px,3vw,34px);margin:0 0 10px}.history-step p{line-height:1.75;margin:0 0 12px}.history-team{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;margin-top:30px}.history-person{border:1px solid #d5d0c6;background:#fff;padding:14px}.history-portrait{aspect-ratio:4/5;background:#e6e2da;display:grid;place-items:center;overflow:hidden}.history-portrait img{width:100%;height:100%;object-fit:cover}.history-initials{font-size:48px;color:#777}.history-person h3{font-size:25px;margin:18px 0 4px}.history-person p{margin:0 0 8px}.history-person{border-bottom:3px solid #fa8f2f}@media(max-width:700px){.history-team{grid-template-columns:1fr}.history-person{max-width:380px;width:100%;margin:auto}.history-journey{padding:40px 0}}
</style>
  <main>
    <section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy">
          <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="about.php">Company</a> / Our History</div>
          <h1>Our History</h1>
          <span class="eyebrow">Established in 2012</span>
          <p>A Journey of Engineering, Manufacturing and Global Growth</p>
          <p>Unicorn Technoflex was founded in 2012 by Vishal Shingala, Prakash Trivedi, and Kishan Patel, with a shared vision of delivering reliable, high-quality manufacturing solutions to industrial customers.</p>
          
        </div>
        <div class="casting-frame"><img src="../assets/img/processes/cnc-machining.webp" alt="CNC machining area shown in the Unicorn Technoflex profile"></div>
      </div>
    </section>
    <section class="section section-paper history-journey"><div class="container"><div class="section-heading"><span class="eyebrow">Since 2012</span><h2>Our Manufacturing Journey</h2></div><div class="history-timeline"><article class="history-step"><h3>Our beginnings</h3><div class="reading-copy"><p>Our journey began with investment casting, where we established a strong foundation in manufacturing expertise, technical precision, and customer relationships.</p><a class="btn btn-outline" href="../processes/investment-casting.php">Explore investment casting →</a></div></article><article class="history-step"><h3>Expansion of manufacturing capabilities</h3><div class="reading-copy"><p>As market demand grew and our engineering expertise evolved, we reached a significant milestone by establishing our own sand casting, forging, and precision machining facilities in India. This strategic expansion enabled us to achieve greater control over manufacturing processes, product quality, operational efficiency, and innovation.</p><a class="btn btn-outline" href="facilities-machinery.php">Explore our facilities →</a></div></article><article class="history-step"><h3>Expanding our global footprint</h3><div class="reading-copy"><p>Building on this foundation, we expanded our presence across Asian markets and began strengthening our global footprint. Our manufacturing operations in India have played a central role in enhancing our production capabilities, technical expertise, and international supply chain reach.</p></div></article><article class="history-step"><h3>Unicorn Technoflex today</h3><div class="reading-copy"><p>Today, Unicorn Technoflex continues to evolve as an integrated manufacturing partner, offering investment casting, sand casting, forging, precision machining, and custom metal component development.</p><p>Our history reflects a journey of continuous improvement, strategic growth, and long-term customer partnerships. Guided by our commitment to quality, integrity, and engineering excellence, we remain focused on delivering reliable manufacturing solutions to industrial customers worldwide.</p><a class="btn btn-outline" href="part-development.php">Explore component development →</a></div></article></div></div></section>
<section class="section history-journey"><div class="container"><div class="section-heading"><span class="eyebrow">The people behind our journey</span><h2>Our Founders &amp; Leadership</h2></div><div class="history-team"><article class="history-person"><div class="history-portrait"><?php if (is_file(__DIR__ . '/../assets/img/team/unicorn-technoflex-vishal-shingala.webp')): ?><img src="../assets/img/team/unicorn-technoflex-vishal-shingala.webp" alt="Vishal Shingala, co-founder of Unicorn Technoflex" loading="lazy"><?php else: ?><span class="history-initials" aria-hidden="true">VS</span><?php endif; ?></div><h3>Vishal Shingala</h3><p>Co-Founder</p></article><article class="history-person"><div class="history-portrait"><?php if (is_file(__DIR__ . '/../assets/img/team/unicorn-technoflex-prakash-trivedi.webp')): ?><img src="../assets/img/team/unicorn-technoflex-prakash-trivedi.webp" alt="Prakash Trivedi, co-founder of Unicorn Technoflex" loading="lazy"><?php else: ?><span class="history-initials" aria-hidden="true">PT</span><?php endif; ?></div><h3>Prakash Trivedi</h3><p>Co-Founder</p></article><article class="history-person"><div class="history-portrait"><?php if (is_file(__DIR__ . '/../assets/img/team/unicorn-technoflex-kishan-patel.webp')): ?><img src="../assets/img/team/unicorn-technoflex-kishan-patel.webp" alt="Kishan Patel, co-founder of Unicorn Technoflex" loading="lazy"><?php else: ?><span class="history-initials" aria-hidden="true">KP</span><?php endif; ?></div><h3>Kishan Patel</h3><p>Co-Founder</p></article></div></div></section>
<section class="section section-paper history-journey"><div class="container split-section"><div class="section-heading"><h2>Looking ahead</h2></div><div class="reading-copy"><p>As we move forward, our vision is to strengthen our manufacturing capabilities, embrace advanced technologies, and build lasting global partnerships while maintaining the values that have defined Unicorn Technoflex since its foundation.</p><a class="btn btn-outline" href="../request-quote.php">Request a Quote →</a></div></div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
