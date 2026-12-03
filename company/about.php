<?php
$title = 'About Unicorn Technoflex | Custom Metal Components, Gujarat';
$description = 'Meet Unicorn Technoflex in Bhojpara, Gujarat. Explore our casting, forging and machining capabilities and how we review custom components with buyers.';
$canonicalPath = 'company/about.php';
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
          <div class="breadcrumb"><a href="../index.php">Home</a> / Company</div>
          <span class="eyebrow">Bhojpara, Gujarat, India</span>
          <h1>About Unicorn Technoflex</h1>
          <p>We supply custom metal components to buyers’ drawings. Our work covers investment casting, sand casting, forging and machining. A buyer can specify a blank for their own machine shop or a finished component ready for inspection against the drawing.</p>
          <div class="hero-actions">
            <a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a>
            <a class="btn btn-outline" href="facilities-machinery.php">Facilities &amp; Machinery →</a>
          </div>
        </div>
        <div class="casting-frame">
          <img src="../assets/img/processes/cnc-machining.webp" width="1024" height="556" alt="CNC milling machines shown in the Unicorn Technoflex company profile">
        </div>
      </div>
    </section>
    <section class="section section-paper" aria-labelledby="about-buyer-heading">
      <div class="container">
        <div class="section-heading">
          <div><span class="eyebrow">For sourcing teams</span><h2 id="about-buyer-heading">Before you <em>place an order.</em></h2></div>
          <p>Start with the questions that matter for your component: where it will be made, how the sample will be approved and which records you need at delivery.</p>
        </div>
        <div class="about-mosaic">
          <a class="about-tile has-photo" href="facilities-machinery.php">
            <img src="../assets/img/processes/cnc-machining.webp" loading="lazy" alt="">
            <div><h3>Facilities &amp; machinery <span aria-hidden="true">↗</span></h3><p>Ask where each operation will take place and who will inspect the finished part.</p></div>
          </a>
          <a class="about-tile has-photo" href="part-development.php">
            <img src="../assets/img/processes/wax-presses.webp" loading="lazy" alt="">
            <div><h3>Your first sample <span aria-hidden="true">↗</span></h3><p>Agree on the drawing revision and the features you want to approve before a production run.</p></div>
          </a>
          <a class="about-tile" href="../quality/quality-inspection.php">
            <div><h3>Quality &amp; inspection <span aria-hidden="true">↗</span></h3><p>Define which dimensions need measuring, how often to check them and what the report should show.</p></div>
          </a>
          <a class="about-tile" href="../quality/certificates-documents.php">
            <div><h3>Certificates &amp; reports <span aria-hidden="true">↗</span></h3><p>Specify the material records and site-specific certificates your purchasing team needs.</p></div>
          </a>
          <div class="about-brand-tile"><img src="../assets/img/unicornlogo.png" alt="Unicorn Technoflex" loading="lazy"></div>
          <a class="about-tile has-photo" href="../contact.php">
            <img src="https://www.unicorntechnoflex.com/images/unicoentechnoflexindia.jpg" loading="lazy" alt="">
            <div><h3>Contact our Gujarat team <span aria-hidden="true">↗</span></h3><p>Discuss your drawing with Unicorn Technoflex in Bhojpara, Gujarat.</p></div>
          </a>
        </div>
      </div>
    </section>
    <section class="section" aria-labelledby="about-processes">
      <div class="container">
        <div class="section-heading">
          <div><span class="eyebrow">Our capabilities</span><h2 id="about-processes">How we make <em>your component.</em></h2></div>
          <p>A single part can involve more than one process. For example, a pump housing can be cast to form its internal passage, then machined where the cover seals against the body.</p>
        </div>
        <div class="feature-grid process-cards">
          <a class="feature-card" href="../processes/investment-casting.php">
            <div class="feature-copy">
              <span class="card-number" aria-hidden="true">01</span>
              <h3>Investment casting</h3>
              <p>For detailed metal shapes made using wax patterns and ceramic moulds.</p>
              <span class="process-link">View process →</span>
            </div>
          </a>
          <a class="feature-card" href="../processes/sand-casting.php">
            <div class="feature-copy">
              <span class="card-number" aria-hidden="true">02</span>
              <h3>Sand casting</h3>
              <p>For cast shapes such as housings, with sand cores where internal passages are needed.</p>
              <span class="process-link">View process →</span>
            </div>
          </a>
          <a class="feature-card" href="../processes/forging.php">
            <div class="feature-copy">
              <span class="card-number" aria-hidden="true">03</span>
              <h3>Forging</h3>
              <p>For blanks and components shaped under pressure, with stock left for machining where specified.</p>
              <span class="process-link">View process →</span>
            </div>
          </a>
          <a class="feature-card" href="../processes/machining.php">
            <div class="feature-copy">
              <span class="card-number" aria-hidden="true">04</span>
              <h3>Machining</h3>
              <p>For the bores, faces, threads and fits that locate a part in its assembly.</p>
              <span class="process-link">View process →</span>
            </div>
          </a>
        </div>
      </div>
    </section>
    <section class="section">
      <div class="container split-section">
        <div class="section-heading"><div>
          <span class="eyebrow">Working with us</span>
          <h2>What happens after <em>you enquire?</em></h2>
        </div></div>
        <div class="reading-copy">
          <p>We start with how the part fits and works. Share the latest drawing revision, material grade and expected quantities. Mark any surface that seals, carries a bearing or mates with another component.</p>
          <p>During review, we clarify which features need machining, what to inspect and which records you need with the order. If sample approval is required, we agree what you will review before the production run.</p>
          <a class="btn btn-outline" href="part-development.php">See how we develop a part →</a>
        </div>
      </div>
    </section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
