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
  <main class="utf-rfq">
<section class="page-hero grid-paper"><div class="container page-hero-copy"><div class="breadcrumb"><a href="index.php">Home</a> / Request a Quote</div><span class="eyebrow">Buyer enquiries</span><h1>Request a Quote</h1><p>Share your drawing or specifications for a current or upcoming requirement. Include the revision, material grade, part weight, quantity and delivery destination.</p></div><div class="rfq-hero-photo"><img src="assets/img/processes/cnc-machining.webp" alt="Precision CNC machining facilities"></div></section><style>
.utf-rfq .page-hero{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);align-items:center;gap:40px;min-height:0;padding:40px max(24px,calc((100% - 1320px)/2));}
.utf-rfq .page-hero .page-hero-copy{width:100%;max-width:none;margin:0;padding:0;min-height:0}
.utf-rfq .rfq-hero-photo img{display:block;width:100%;aspect-ratio: 16/10;object-fit:cover;border:1px solid #191713;box-shadow:6px 6px #fa8f2f}
.utf-rfq .page-hero + style + .section{padding-top:32px}
.utf-rfq .rfq-aside .rfq-photo{display:none}
@media(max-width:900px){.utf-rfq .page-hero{grid-template-columns:1fr;gap:24px;padding:28px 24px}.utf-rfq .rfq-hero-photo img{aspect-ratio:16/9}}
.utf-rfq .rfq-layout{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,2fr);gap:32px;align-items:start}
.utf-rfq .rfq-aside{display:grid;gap:20px;min-width:0}
.utf-rfq .rfq-info{border:1px solid #191713;padding:24px;background:#efede5}
.utf-rfq .rfq-info h2{font-family:var(--display);font-size:30px;margin:0 0 16px}
.utf-rfq .rfq-info p,.utf-rfq .rfq-info li{line-height:1.6;margin-bottom:10px}
.utf-rfq .rfq-info a{overflow-wrap:anywhere}
.utf-rfq .rfq-photo{margin:0;position:relative}
.utf-rfq .rfq-photo img{width:100%;height:auto;aspect-ratio:4/3;object-fit:cover}
.utf-rfq .quote-form{min-width:0;padding:clamp(18px,3vw,36px);border:1px solid #191713;background:#f6f3ec;display:grid;gap:18px}
.utf-rfq .quote-form .form-row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.utf-rfq .quote-form label{min-width:0}
.utf-rfq .quote-form input:not([type=checkbox]),.utf-rfq .quote-form textarea{width:100%;min-width:0;box-sizing:border-box}
.utf-rfq .quote-form input[type=file]{font-size:14px}
.utf-rfq .rfq-step{font-family:var(--display);font-size:25px;text-transform:uppercase;border-bottom:1px solid #b8b6aa;padding-bottom:10px;margin:12px 0 0}
.utf-rfq .process-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.utf-rfq .rfq-actions{display:flex;flex-wrap:wrap;gap:12px}
.utf-rfq .rfq-actions .btn{flex:1 1 210px;justify-content:center;white-space:normal;text-align:center}
.utf-rfq .rfq-note{font-size:14px;line-height:1.6;margin:0}
@media(max-width:900px){.utf-rfq .rfq-layout{grid-template-columns:1fr}.utf-rfq .rfq-aside{order:2}}
@media(max-width:560px){.utf-rfq .quote-form .form-row,.utf-rfq .process-options{grid-template-columns:1fr}}
</style><section class="section grid-paper"><div class="container quote-layout rfq-layout"><aside class="rfq-aside">
          <figure class="rfq-photo"><img src="assets/img/processes/cnc-machining.webp" alt="CNC milling machines at the workshop"><figcaption>Precision machining</figcaption></figure><div class="rfq-info"><h2>Prepare your RFQ</h2><ul class="check-list"><li>Drawing and revision number</li><li>Material grade and specifications</li><li>Sample and production quantities</li><li>Critical tolerances and inspection requirements</li><li>Delivery destination and target date</li></ul><a href="resources/drawing-submission-guide.php">Drawing submission guide →</a></div><div class="rfq-info"><h2>Contact our team</h2><p>Need help with a component or manufacturing process?</p><p><a href="mailto:kishan@unicorntechnoflex.com">kishan@unicorntechnoflex.com</a></p><p><a href="tel:+919727201111">+91 97272 01111</a></p><a href="quality/certificates-documents.php">Certificates &amp; Documents →</a></div></aside>
          <form method="post" action="send-enquiry.php" enctype="multipart/form-data" id="quoteForm" class="quote-form">
            <div hidden aria-hidden="true"><label>Leave this field blank <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off"></label></div>
            <h2>Your enquiry</h2><p class="rfq-note">Fields marked * are required. Other details help our team review your requirement.</p><h3 class="rfq-step">01 / Contact details</h3>
            <div class="form-row">
              <label>Name * <input required name="name" autocomplete="name" maxlength="120">
              </label>
              <label>Company * <input required name="company" autocomplete="organization" maxlength="200">
              </label>
            </div>
            <div class="form-row">
              <label>Work email * <input required type="email" name="email" autocomplete="email" maxlength="254">
              </label>
              <label>Country * <input required name="country" autocomplete="country-name" maxlength="120">
              </label>
            </div>
            <h3 class="rfq-step">02 / Component requirements</h3><div class="form-row">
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
            <h3 class="rfq-step">03 / Quantity &amp; delivery</h3><div class="form-row">
              <label>Sample quantity <input name="sample_qty" inputmode="numeric" maxlength="120">
              </label>
              <label>Production quantity <input name="production_qty" value="<?= enquiryValue('production_qty') ?>" inputmode="numeric" maxlength="250">
              </label>
            </div>
            <div class="form-row">
              <label>Delivery location <input name="destination">
              </label>
              <label>Target date <input name="target_date" type="date" min="<?= (new DateTimeImmutable('today', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d') ?>">
              </label>
            </div>
            
            <h3 class="rfq-step">04 / Drawings &amp; submission</h3><label class="check-agree">
              <input type="checkbox" name="nda"> I need an NDA / confidential drawing handling before sharing files.</label>
            <label>Additional requirements <textarea name="message" rows="4" maxlength="6000"></textarea>
            </label>
            <?php if (filter_var(require __DIR__ . '/common/mail-settings.php', FILTER_VALIDATE_EMAIL)): ?>
            <label>Drawing for email (PDF, up to 5 MB)<input type="file" name="drawing" accept="application/pdf"></label>
            <?php endif; ?>
            <p class="rfq-note">If you need an NDA, please arrange confidentiality terms before uploading sensitive drawings.</p><div class="rfq-actions"><?php if (filter_var(require __DIR__ . '/common/mail-settings.php', FILTER_VALIDATE_EMAIL)): ?><button type="submit" name="channel" value="email" class="btn btn-orange">Send RFQ by email ↗</button><?php endif; ?>
            <button class="btn btn-outline" name="channel" value="whatsapp" type="submit">Continue on WhatsApp <b>↗</b>
            </button></div>
            <p class="form-status" id="formStatus" role="status">Review your message in WhatsApp before sending. Attach drawings in the chat after agreeing any confidentiality requirements.</p>
          </form></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
