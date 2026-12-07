<?php
$title = 'Request a Casting, Forging or Machining Quote | Unicorn Technoflex';
$description = 'Request a quotation for custom metal components. Send a drawing, material grade, sample quantity and production volume to Unicorn Technoflex in Gujarat.';
$canonicalPath = 'request-quote.php';
$base = '';
function enquiryValue(string $field): string
{
    $value = $_POST[$field] ?? '';
    return is_string($value) ? htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '';
}
$common = __DIR__ . '/common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper"><div class="container page-hero-copy"><div class="breadcrumb"><a href="index.php">Home</a> / Request a Quote</div><span class="eyebrow">Buyer enquiries</span><h1>Request a Quote</h1><p>Share your drawing or specifications for a current or upcoming requirement. Include the revision, material grade, part weight, quantity and delivery destination.</p></div></section><section class="section grid-paper"><div class="container quote-layout rfq-layout">
          <figure class="rfq-photo"><img src="assets/img/processes/cnc-machining.webp" alt="CNC milling machines at the workshop"><figcaption>Precision machining</figcaption></figure>
          <form method="post" action="send-enquiry.php" enctype="multipart/form-data" id="quoteForm" class="quote-form">
            <h2>Your enquiry</h2>
            <div class="form-row">
              <label>Name <input required name="name" autocomplete="name">
              </label>
              <label>Company <input required name="company" autocomplete="organization">
              </label>
            </div>
            <div class="form-row">
              <label>Work email <input required type="email" name="email" autocomplete="email">
              </label>
              <label>Country <input required name="country" autocomplete="country-name">
              </label>
            </div>
            <div class="form-row">
              <label>Part name / number <input name="part" value="<?= enquiryValue('part') ?>">
              </label>
              <label>Material specification <input name="material" value="<?= enquiryValue('material') ?>">
              </label>
            </div>
            <fieldset>
              <legend>Required process (select all that apply)</legend>
              <div class="process-options">
                <label>
                  <input type="checkbox" name="process[]" value="Investment casting">Investment casting</label>
                <label><input type="checkbox" name="process[]" value="Shell moulding casting">Shell moulding casting</label>
                <label><input type="checkbox" name="process[]" value="No-bake casting">No-bake casting</label>
                <label><input type="checkbox" name="process[]" value="Sand casting">Sand casting (route to be reviewed)</label>
                <label>
                  <input type="checkbox" name="process[]" value="Forging">Forging</label>
                <label>
                  <input type="checkbox" name="process[]" value="Machining">CNC / VMC / HMC machining</label>
                <label><input type="checkbox" name="process[]" value="Laboratory and quality inspection">Laboratory &amp; quality inspection</label>
              </div>
            </fieldset>
            <div class="form-row">
              <label>Sample quantity <input name="sample_qty" inputmode="numeric">
              </label>
              <label>Production quantity <input name="production_qty" value="<?= enquiryValue('production_qty') ?>" inputmode="numeric">
              </label>
            </div>
            <div class="form-row">
              <label>Delivery location <input name="destination">
              </label>
              <label>Target date <input name="target_date" type="date">
              </label>
            </div>
            
            <label class="check-agree">
              <input type="checkbox" name="nda"> I need an NDA / confidential drawing handling before sharing files.</label>
            <label>Additional requirements <textarea name="message" rows="4"></textarea>
            </label>
            <?php if (filter_var(require __DIR__ . '/common/mail-settings.php', FILTER_VALIDATE_EMAIL)): ?>
            <label>Drawing for email (PDF, up to 5 MB)<input type="file" name="drawing" accept="application/pdf"></label>
            <button type="submit" name="channel" value="email" class="btn btn-outline">Send by email</button>
            <?php endif; ?>
            <button class="btn btn-orange" name="channel" value="whatsapp" type="submit">Continue on WhatsApp <b>↗</b>
            </button>
            <p class="form-status" id="formStatus" role="status">Review your message in WhatsApp before sending. Attach drawings in the chat after agreeing any confidentiality requirements.</p>
          </form></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
