<?php
$title = 'Frequently Asked Questions | Unicorn Technoflex';
$description = 'Find answers to common questions about minimum order quantities, samples, tooling, lead times and confidential drawings.';
$canonicalPath = 'resources/faq.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper"><div class="container page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Frequently Asked Questions</div><span class="eyebrow">Buyer resources</span><h1>Frequently Asked Questions</h1><p>Find answers to common questions about minimum order quantities, samples, tooling, lead times and confidential drawings.</p></div></section><section class="section section-paper">
        <div class="container">
          <div class="faq-list">
            <details class="faq-item">
              <summary>MOQ</summary>
              <p>confirm after reviewing process, material and order quantities.</p>
            </details>
            <details class="faq-item">
              <summary>Samples</summary>
              <p>agree quantity, inspection scope and timing before development.</p>
            </details>
            <details class="faq-item">
              <summary>Tooling</summary>
              <p>confirm scope, ownership and any maintenance terms in writing.</p>
            </details>
            <details class="faq-item">
              <summary>Lead time</summary>
              <p>quote after drawing, tooling and approval requirements are reviewed.</p>
            </details>
            <details class="faq-item">
              <summary>Shipping</summary>
              <p>share destination and packaging requirements for a delivery review.</p>
            </details>
            <details class="faq-item">
              <summary>NDA</summary>
              <p>request and agree an NDA before sending confidential drawings.</p>
            </details>
          </div>
        </div>
      </section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
