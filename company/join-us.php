<?php
$title = 'Careers in Manufacturing | Unicorn Technoflex';
$description = 'Explore casting, forging, machining and inspection work at Unicorn Technoflex in Gujarat. Find out how to send a career enquiry and CV.';
$canonicalPath = 'company/join-us.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main class="careers">
    <section class="careers-hero">
      <img src="../assets/img/processes/cnc-machining.webp" width="1024" height="556" alt="CNC machining area at the workshop" fetchpriority="high">
      <div class="container">
        <div class="careers-lead">
          <span class="eyebrow">Careers · Bhojpara, Gujarat</span>
          <h1>Join Unicorn<br>Technoflex</h1>
          <p>It takes many hands to turn a drawing into a working part. Tell us where yours fit, from preparing a wax pattern to checking the final machined bore.</p>
          <a class="btn btn-orange" href="#career-enquiry">Send a career enquiry ↗</a>
        </div>
      </div>
    </section>
    <section class="section section-paper">
      <div class="container">
        <div class="section-heading">
          <div><span class="eyebrow">The work</span><h2>Explore our <em>work areas.</em></h2></div>
          <p>Choose the area closest to your experience. Each link shows the processes or checks involved in our components.</p>
        </div>
        <div class="feature-grid process-cards">
          <a class="feature-card" href="../processes/investment-casting.php"><div class="feature-copy">
            <h3>Foundry</h3><p>Wax patterns, ceramic shells and sand moulds give cast components their shape.</p><span class="process-link">Explore casting →</span>
          </div></a>
          <a class="feature-card" href="../processes/forging.php"><div class="feature-copy">
            <h3>Forging</h3><p>Follow a billet through forming, trimming and the checks on a forged blank.</p><span class="process-link">Explore forging →</span>
          </div></a>
          <a class="feature-card" href="../processes/machining.php"><div class="feature-copy">
            <h3>Machining</h3><p>See how setups, cutting tools and drawing tolerances come together on the shop floor.</p><span class="process-link">Explore machining →</span>
          </div></a>
          <a class="feature-card" href="../quality/quality-inspection.php"><div class="feature-copy">
            <h3>Quality &amp; inspection</h3><p>See how drawing requirements translate into measurements and inspection records.</p><span class="process-link">Explore inspection →</span>
          </div></a>
        </div>
      </div>
    </section>
    <section class="section" id="career-enquiry">
      <div class="container split-section">
        <div class="section-heading"><div><span class="eyebrow">Introduce yourself</span><h2>Tell us about <em>your experience.</em></h2></div></div>
        <div class="reading-copy">
          <p>Email your CV with the work area you are interested in, your location and when you can start. Include one example of a part, machine setup, inspection task or college project you have worked on.</p>
          <a class="btn btn-orange" href="mailto:kishan@unicorntechnoflex.com?subject=Career%20enquiry%20-%20Unicorn%20Technoflex">Email your CV ↗</a>
          <p><a href="mailto:kishan@unicorntechnoflex.com">kishan@unicorntechnoflex.com</a></p>
        </div>
      </div>
    </section>
    <section class="section grid-paper">
      <div class="container split-section">
        <div class="section-heading"><h2>Candidate <em>questions.</em></h2></div>
        <div class="careers-questions">
          <details><summary>How do I check whether a position is open?</summary><p>Email the team with the type of work you are seeking. Ask about current openings, the work location and the experience needed for that role.</p></details>
          <details><summary>What can I include if I am starting my career?</summary><p>Include your qualification, any workshop training and a project you can explain. Describe your own contribution and the tools you used.</p></details>
          <details><summary>Where is Unicorn Technoflex based?</summary><p>Our contact address is Plot No. 74, 75, Rolex Industrial Park, NH 27, Bhojpara, Gujarat 360311, India. <a href="../contact.php">Contact the team →</a></p></details>
        </div>
      </div>
    </section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
