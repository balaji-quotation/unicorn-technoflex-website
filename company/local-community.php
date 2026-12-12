<?php
$title = 'Our Local Community | Unicorn Technoflex';
$description = 'Discover Unicorn Technoflex’s approach to local employment, technical education, responsible manufacturing and community engagement in Gondal, Gujarat.';
$canonicalPath = 'company/local-community.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
    <section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy">
          <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="about.php">Company</a> / Our Local Community</div>
          <h1>Our Local Community</h1>
          <p>Growing together with the people and communities around us.</p>
          <p>At Unicorn Technoflex, we believe that sustainable industrial growth begins with people. Our roots in Bhojpara, Gondal, Gujarat shape our commitment to local talent, responsible manufacturing and meaningful community relationships.</p>
        </div>
        <div class="casting-frame"><?php if (is_file(__DIR__ . '/../assets/img/unicorn-technoflex-local-community-employee-engagement.webp')): ?><img src="../assets/img/unicorn-technoflex-local-community-employee-engagement.webp" alt="Unicorn Technoflex local community and employee engagement"><?php else: ?><div style="aspect-ratio:3/2;display:grid;place-items:center;background:#e6e2da;padding:24px;text-align:center">People. Skills. Community.</div><?php endif; ?></div>
      </div>
    </section>
    <style>
      .community-section{padding:56px 0}.community-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0;margin-top:32px;border-top:1px solid #20201c;border-left:1px solid #20201c}.community-card{display:flex;flex-direction:column;align-items:flex-start;padding:clamp(24px,3vw,36px);background:transparent;border:0;border-right:1px solid #20201c;border-bottom:1px solid #20201c;min-height:240px}.community-card .community-card-title{text-transform:uppercase;font-size:clamp(24px,2.4vw,32px);line-height:1.05;margin:16px 0 12px}.community-card p{line-height:1.65;margin:0 0 24px}.community-number{color:#fa8f2f;font-weight:700;letter-spacing:.08em}.community-card .community-link{display:inline-block;margin-top:auto;color:#fa8f2f;font-weight:700;text-transform:uppercase;text-decoration:none;font-size:14px}.community-card .community-link:hover{text-decoration:underline;color:#20201c}.community-heading{display:block;width:100%;max-width:760px;margin:0 0 18px;text-align:left}.community-heading .eyebrow{display:flex;align-items:center;margin:0 0 16px}.community-heading h2{display:block;width:100%;text-align:left}.community-heading h2{font-size:clamp(36px,5vw,68px);line-height:.95;margin:12px 0 0;text-transform:uppercase}.community-heading .eyebrow{color:#fa8f2f}.community-intro{max-width:650px;line-height:1.7;margin:0 0 32px;text-align:left}.community-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:20px}@media(max-width:900px){.community-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.community-grid{grid-template-columns:1fr}.community-section{padding:36px 0}.community-card{min-height:0}}
    </style>
    <section class="section section-paper grid-paper community-section">
      <div class="container">
        <div class="community-heading"><span class="eyebrow">Our commitment</span><h2>Building stronger<br>communities</h2></div>
        <p class="community-intro">We aim to create lasting value beyond the components we manufacture. Our approach focuses on developing people, encouraging technical learning and building respectful relationships with the communities in which we operate.</p>
        <div class="community-grid">
          <article class="community-card"><span class="community-number">01</span><h2 class="community-card-title">Local employment</h2><p>We welcome interest from local talent and experienced manufacturing professionals. We value practical skills, a willingness to learn and a commitment to quality.</p><a href="join-us.php" class="community-link">Explore careers →</a></article>
          <article class="community-card"><span class="community-number">02</span><h2 class="community-card-title">Technical education</h2><p>We welcome enquiries from colleges and training institutes interested in casting, forging, machining and industrial inspection. Visits are subject to availability and safety requirements.</p><a href="mailto:kishan@unicorntechnoflex.com?subject=Technical%20visit%20enquiry" class="community-link">Enquire about a visit →</a></article>
          <article class="community-card"><span class="community-number">03</span><h2 class="community-card-title">Employee welfare</h2><p>We recognise the importance of a safe, respectful working environment, practical training and opportunities for professional development.</p></article>
          <article class="community-card"><span class="community-number">04</span><h2 class="community-card-title">Responsible manufacturing</h2><p>We aim to encourage efficient use of materials, responsible waste handling and awareness of environmental impacts in our manufacturing activities.</p></article>
          <article class="community-card"><span class="community-number">05</span><h2 class="community-card-title">Local business relationships</h2><p>We value constructive relationships with local suppliers, service providers and industrial partners who share our focus on quality and reliability.</p></article>
          <article class="community-card"><span class="community-number">06</span><h2 class="community-card-title">Community engagement</h2><p>We welcome dialogue with local organisations and educational institutions about opportunities for meaningful collaboration.</p></article>
        </div>
      </div>
    </section>
    <section class="section community-section"><div class="container split-section"><div class="section-heading"><h2>Connect with our local team</h2></div><div class="reading-copy"><p>For educational visits, career enquiries or community collaboration, please introduce your organisation and explain your objectives. For group visits, include the course, group size and preferred dates.</p><p>Plot No. 74, 75, Rolex Industrial Park, NH 27, Bhojpara, Gujarat 360311, India.</p><p>Call <a href="tel:+919727201111">+91 97272 01111</a> to arrange a meeting before travelling.</p><div class="community-actions"><a class="btn btn-outline" href="../contact.php">Contact our team →</a></div></div></div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
