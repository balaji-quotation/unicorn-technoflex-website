<?php
$title = 'Our Local Community | Unicorn Technoflex';
$description = 'Find our Bhojpara location and get in touch about a visit, training enquiry or local collaboration.';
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
      <div class="container ">
        <div class="page-hero-copy">
          <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="about.php">Company</a> / Our Local Community</div>
          <h1>Our Local Community</h1>
          <p>Find our Bhojpara location and get in touch about a visit, training enquiry or local collaboration.</p>
        </div>
      </div>
    </section>
    <section class="section section-paper">
      <div class="container split-section">
        <div class="section-heading"><h2>Find us in Bhojpara</h2></div>
        <div class="reading-copy"><p>Our contact address is Plot No. 74, 75, Rolex Industrial Park, NH 27, Bhojpara, Gujarat 360311, India. Contact the team before travelling to discuss the purpose and availability of a visit.</p><p><a class="btn btn-outline" href="../contact.php">Contact the Bhojpara team →</a></p></div>
      </div>
    </section>
    <section class="section">
      <div class="container split-section">
        <div class="section-heading"><h2>Local enquiries</h2></div>
        <div class="reading-copy"><p>If you represent a technical institute or local organisation, introduce your group and the topic you would like to discuss. Include a proposed date, group size and contact person so the team can review the request.</p><a class="btn btn-outline" href="../contact.php">Contact our team →</a></div>
      </div>
    </section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
