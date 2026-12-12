<?php
$title = 'Corporate Responsibility | Unicorn Technoflex';
$description = 'Explore Unicorn Technoflex’s commitment to responsible manufacturing, business ethics, employee safety, quality and environmental awareness.';
$canonicalPath = 'company/corporate-responsibility.php';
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
          <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="about.php">Company</a> / Corporate Responsibility</div>
          <h1>Corporate Responsibility</h1>
          <p>Responsible manufacturing. Ethical business. Sustainable growth.</p>
          <p>At Unicorn Technoflex, we believe that long-term industrial success depends on responsible decisions, respect for people and a commitment to quality. Our approach extends from component development to manufacturing, inspection and customer relationships.</p>
          
        </div>
        <div class="casting-frame"><?php $responsibilityPhoto = 'assets/img/unicorn-technoflex-investment-casting-foundry-engineering-team.webp'; if (!is_file(__DIR__ . '/../' . $responsibilityPhoto)) { $responsibilityPhoto = 'assets/img/processes/unicorn-technoflex-investment-casting-foundry-engineering-team.webp'; } if (!is_file(__DIR__ . '/../' . $responsibilityPhoto)) { $responsibilityPhoto = 'assets/img/processes/wax-presses.webp'; } ?><img src="../<?= htmlspecialchars($responsibilityPhoto, ENT_QUOTES, 'UTF-8') ?>" alt="Unicorn Technoflex investment casting manufacturing facility"></div>
      </div>
    </section>
    <style>.responsibility-section .section-heading{display:block}.responsibility-section .section-heading>div{max-width:100%}.responsibility-section .section-heading>p{max-width:760px;width:100%;margin:18px 0 0}.responsibility-section .feature-grid.process-cards{grid-template-columns:repeat(3,minmax(0,1fr))!important}.responsibility-section .feature-copy h3{font-family:var(--display);text-transform:uppercase}.responsibility-section .responsibility-static{cursor:default}@media(max-width:900px){.responsibility-section .feature-grid.process-cards{grid-template-columns:repeat(2,minmax(0,1fr))!important}}@media(max-width:600px){.responsibility-section .feature-grid.process-cards{grid-template-columns:1fr!important}}</style>
    <section class="hero grid-paper responsibility-section"><div class="container">
      <div class="section-heading"><div><span class="eyebrow">Our responsibility</span><h2>Manufacturing with <em>responsibility.</em></h2></div><p>Our approach to responsible manufacturing brings together ethical business conduct, people, environmental awareness and the quality requirements of our industrial customers.</p></div>
      <div class="feature-grid process-cards">
        <a class="feature-card" href="../contact.php"><div class="feature-copy"><h3>Business ethics &amp; integrity</h3><p>We value honest communication, fair business practices and clear commercial commitments. We encourage customers and suppliers to communicate their compliance requirements before an order is agreed.</p><span class="process-link">Contact our team →</span></div></a>
        <a class="feature-card" href="local-community.php"><div class="feature-copy"><h3>Health &amp; workplace safety</h3><p>We recognise the importance of safe working practices, appropriate protective equipment, training and hazard awareness across casting, forging and machining operations.</p><span class="process-link">Our local community →</span></div></a>
        <article class="feature-card responsibility-static"><div class="feature-copy"><h3>Environmental responsibility</h3><p>We aim to use materials and energy responsibly, reduce avoidable waste and encourage appropriate handling of manufacturing residues. Site-specific environmental requirements can be discussed during supplier review.</p></div></article>
        <a class="feature-card" href="../quality/quality-inspection.php"><div class="feature-copy"><h3>Quality &amp; product responsibility</h3><p>We work with buyers to define material grades, drawing revisions, critical dimensions and acceptance criteria before production. Inspection and reporting requirements are agreed against the component specification.</p><span class="process-link">Quality &amp; inspection →</span></div></a>
        <a class="feature-card" href="facilities-machinery.php"><div class="feature-copy"><h3>Responsible supply chain</h3><p>We value reliable suppliers and transparent manufacturing arrangements. Where an order involves multiple operations, we encourage clear agreement on manufacturing locations, responsibilities and supporting records.</p><span class="process-link">Explore facilities →</span></div></a>
        <a class="feature-card" href="local-community.php"><div class="feature-copy"><h3>People &amp; community</h3><p>We recognise the value of local talent, technical education, respectful workplaces and constructive relationships with the communities around our manufacturing operations.</p><span class="process-link">Community engagement →</span></div></a>
      </div></div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>Transparency &amp; <em>customer confidence.</em></h2></div><div class="reading-copy"><p>Share your supplier code of conduct, visitor safety requirements, environmental reporting criteria and inspection requirements with your enquiry. We can discuss the relevant manufacturing route, acceptance criteria and supporting records before production.</p><a class="btn btn-outline" href="../quality/certificates-documents.php">Certificates &amp; documents →</a></div></div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
