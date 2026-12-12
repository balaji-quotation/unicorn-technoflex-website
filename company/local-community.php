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
    <style>.community-section{padding:56px 0}.community-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:20px}.community-section .community-static{cursor:default}.community-section .feature-copy h3{font-family:var(--display);text-transform:uppercase}@media(max-width:600px){.community-section{padding:36px 0}}.community-commitment .section-heading{display:block}.community-commitment .section-heading>div{max-width:100%}.community-commitment .section-heading>p{max-width:760px;width:100%;margin:18px 0 0}.community-commitment .feature-grid.process-cards{grid-template-columns:repeat(3,minmax(0,1fr))!important}@media(max-width:900px){.community-commitment .feature-grid.process-cards{grid-template-columns:repeat(2,minmax(0,1fr))!important}}@media(max-width:600px){.community-commitment .feature-grid.process-cards{grid-template-columns:1fr!important}}</style>
    <section class="hero grid-paper community-section community-commitment">
      <div class="container">
        <div class="section-heading">
          <div><span class="eyebrow">Our commitment</span><h2>Building stronger <em>communities.</em></h2></div>
          <p>We aim to create lasting value beyond the components we manufacture. Our approach focuses on developing people, encouraging technical learning and building respectful relationships with the communities in which we operate.</p>
        </div>
        <div class="feature-grid process-cards">
          <a class="feature-card" href="join-us.php"><div class="feature-copy"><h3>Local employment</h3><p>We welcome interest from local talent and experienced manufacturing professionals. We value practical skills, a willingness to learn and a commitment to quality.</p><span class="process-link">Explore careers →</span></div></a>
          <a class="feature-card" href="mailto:kishan@unicorntechnoflex.com?subject=Technical%20visit%20enquiry"><div class="feature-copy"><h3>Technical education</h3><p>We welcome enquiries from colleges and training institutes interested in casting, forging, machining and industrial inspection. Visits are subject to availability and safety requirements.</p><span class="process-link">Enquire about a visit →</span></div></a>
          <article class="feature-card community-static"><div class="feature-copy"><h3>Employee welfare</h3><p>We recognise the importance of a safe, respectful working environment, practical training and opportunities for professional development.</p></div></article>
          <article class="feature-card community-static"><div class="feature-copy"><h3>Responsible manufacturing</h3><p>We aim to encourage efficient use of materials, responsible waste handling and awareness of environmental impacts in our manufacturing activities.</p></div></article>
          <article class="feature-card community-static"><div class="feature-copy"><h3>Local business relationships</h3><p>We value constructive relationships with local suppliers, service providers and industrial partners who share our focus on quality and reliability.</p></div></article>
          <article class="feature-card community-static"><div class="feature-copy"><h3>Community engagement</h3><p>We welcome dialogue with local organisations and educational institutions about opportunities for meaningful collaboration.</p></div></article>
        </div>
      </div>
    </section>
    <section class="section community-section"><div class="container split-section"><div class="section-heading"><h2>Connect with our local team</h2></div><div class="reading-copy"><p>For educational visits, career enquiries or community collaboration, please introduce your organisation and explain your objectives. For group visits, include the course, group size and preferred dates.</p><p>Plot No. 74, 75, Rolex Industrial Park, NH 27, Bhojpara, Gujarat 360311, India.</p><p>Call <a href="tel:+919727201111">+91 97272 01111</a> to arrange a meeting before travelling.</p><div class="community-actions"><a class="btn btn-outline" href="../contact.php">Contact our team →</a></div></div></div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
