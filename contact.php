<?php
$title = 'Contact & Factory Location in Gondal | Unicorn Technoflex';
$description = 'Contact Unicorn Technoflex in Gondal, Gujarat, India by email or WhatsApp. Get factory directions or discuss your casting, forging and machining requirements.';
$canonicalPath = 'contact.php';
$base = '';
$common = __DIR__ . '/common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main class="contact-page">
    <section class="page-hero grid-paper">
      <div class="container contact-layout">
        <div class="page-hero-copy">
          <div class="breadcrumb"><a href="index.php">Home</a> / Contact</div>
          <h1>Contact Unicorn Technoflex</h1>
          <p>Speak to our team in Gondal, Gujarat about your casting, forging or machining requirements.</p>
          <div class="contact-links">
            <a href="mailto:kishan@unicorntechnoflex.com">kishan@unicorntechnoflex.com</a>
            <a href="https://wa.me/919727201111">WhatsApp +91 97272 01111 ↗</a>
          </div>
          <h2 id="factory-location">Factory location</h2>
          <address>Plot No. 74, 75, Rolex Industrial Park,<br>NH 27, Bhojpara, Gujarat 360311, India</address>
          <a class="btn btn-outline" href="https://www.google.com/maps/dir/?api=1&amp;destination=Unicorn+Technoflex%2C+Gondal%2C+Gujarat%2C+India" target="_blank" rel="noopener noreferrer">Get directions ↗</a>
        </div>
        <iframe title="Map search for Unicorn Technoflex in Gondal" width="600" height="350" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen src="https://maps.google.com/maps?q=Unicorn+Technoflex%2C+Gondal%2C+Gujarat%2C+India&amp;z=16&amp;output=embed"></iframe>
      </div>
    </section>
    <section class="section-paper">
      <div class="container contact-layout">
        <div class="split-copy">
          <h2>Request a <em>quote</em></h2>
          <p>Send your drawing with these details for review.</p>
        </div>
        <div>
          <ul class="check-list">
            <li>Part number and drawing revision</li>
            <li>Material and quantity</li>
            <li>Delivery location and target date</li>
          </ul>
          <a class="btn btn-orange" href="request-quote.php">Request a Quote ↗</a>
        </div>
      </div>
    </section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
