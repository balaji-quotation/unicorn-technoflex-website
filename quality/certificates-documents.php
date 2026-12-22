<?php
$title = 'Quality Certificates & Inspection Reports | Unicorn Technoflex';
$description = 'Request material certificates, inspection reports and manufacturing records for your component. Confirm the documents needed before order release.';
$canonicalPath = 'quality/certificates-documents.php';
$base = '../';
$documents = [
    'gst-certificate' => 'GST Registration Certificate',
    'gpcb' => 'Gujarat Pollution Control Board Certificate',
    'tan-certificate' => 'TAN Registration Certificate',
    'quality-management' => 'ISO Certificate',
    'iec' => 'Importer-Exporter Code (IEC) Certificate',
];
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main class="utf-docs">
<style>
.utf-docs .document-cards{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px}.utf-docs .document-card{margin:0;min-width:0;display:flex;flex-direction:column;border:1px solid #b8b6aa}.utf-docs .document-cover{aspect-ratio:3/4;height:auto;min-height:0;overflow:hidden}.utf-docs .document-cover img{width:100%;height:100%;object-fit:contain}.utf-docs .document-card figcaption{padding:16px;font-weight:700}.utf-docs .doc-detail{padding:0 16px 20px;font-size:15px;line-height:1.6}.utf-docs .hero-actions .btn{display:inline-flex;align-items:center;justify-content:center;min-height:54px}.utf-docs #document-previews{scroll-margin-top:120px}.utf-docs .doc-note{margin:0 0 28px;max-width:850px}.utf-docs .doc-label{display:block;font-size:12px;font-weight:700;margin-top:8px;color:#555}@media(max-width:1200px){.utf-docs .document-cards{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:850px){.utf-docs .document-cards{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:560px){.utf-docs .document-cards{grid-template-columns:1fr}}
</style>
<section class="page-hero grid-paper"><div class="container casting-intro"><div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Quality / Certificates &amp; Documents</div><span class="eyebrow">Quality documentation</span><h1>Certificates &amp; Documents</h1><p>Understand the quality records, material certificates and inspection reports to specify for your custom metal components. Confirm document availability and acceptance requirements before order release.</p><div class="hero-actions"><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a><a class="btn btn-outline" href="#document-previews">Explore Documents ↓</a></div></div><div class="casting-frame"><img src="../assets/img/processes/cnc-machining.webp" alt="CNC machining equipment for custom metal component manufacturing" loading="eager"></div></div></section>
    <section class="section" aria-labelledby="document-previews">
      <div class="container">
        <div class="section-heading">
          <div><span class="eyebrow">Buyer documentation</span><h2 id="document-previews">Quality records &amp; <em>reports.</em></h2></div>
        </div>
        <p class="doc-note">The following document categories help you specify your requirements. Sample previews are illustrative only and do not establish certification status or document availability for a particular order.</p><div class="document-cards">
          <?php foreach ($documents as $slug => $name):
              $preview = '';
              $pdfPath = 'assets/img/documents/' . ($slug === 'iec' ? 'unicorn-technoflex-iec-certificate.pdf' : 'unicorn_technoflex_certificate_gujarat_pollution_control_board.pdf');
              $pageCount = $slug === 'iec' ? 1 : 2;
              $pdf = in_array($slug, ['gpcb','iec'], true) && is_file(dirname(__DIR__) . '/' . $pdfPath) ? $base . $pdfPath : '';
              if ($slug === 'gpcb' && is_file(dirname(__DIR__) . '/assets/img/documents/gpcb.webp')) $preview = $base . 'assets/img/documents/gpcb.webp';
              foreach (['jpg', 'webp', 'png', 'jpeg'] as $extension) {
                  $path = 'assets/img/documents/' . ($slug === 'gst-certificate' ? 'GST_Certificate' : ($slug === 'tan-certificate' ? 'unicorn_tan_certificate' : ($slug === 'quality-management' ? 'unicorn_iso_certificate' : $slug))) . '.' . $extension;
                  if (is_file(dirname(__DIR__) . '/' . $path)) {
                      $preview = $base . $path;
                      break;
                  }
              }
          ?>
            <figure class="document-card">
              <div class="document-cover">
                <?php if ($pdf !== ''): ?>
                  <a class="doc-open" data-pdf="1" href="<?= htmlspecialchars($pdf, ENT_QUOTES) ?>" aria-label="View PDF certificate"><?php if ($preview !== ''): ?><img src="<?= htmlspecialchars($preview, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($name, ENT_QUOTES) ?> preview"><?php else: ?><div class="document-sheet"><span class="document-sample">PDF · <?= $pageCount ?> <?= $pageCount === 1 ? 'page' : 'pages' ?></span><strong><?= htmlspecialchars($name) ?></strong><span class="document-lines"></span></div><?php endif; ?></a>
                <?php elseif ($preview !== ''): ?>
                  <a class="doc-open" href="<?= htmlspecialchars($preview, ENT_QUOTES) ?>" aria-label="View <?= htmlspecialchars($name, ENT_QUOTES) ?>"><img src="<?= htmlspecialchars($preview, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($name) ?> preview" loading="lazy"></a>
                <?php else: ?>
                  <div class="document-sheet">
                    <span class="document-sample"><?= in_array($slug, ['gst-certificate','gpcb','tan-certificate','quality-management','iec'], true) ? 'Not uploaded' : 'Sample' ?></span>
                    <strong aria-hidden="true"><?= htmlspecialchars($name) ?></strong>
                    <span class="document-lines" aria-hidden="true"></span>
                  </div>
                <?php endif; ?>
              </div>
              <figcaption><?= htmlspecialchars($name) ?><span class="doc-label"><?= $pdf !== '' ? ('PDF document — ' . $pageCount . ($pageCount === 1 ? ' page' : ' pages')) : ($preview !== '' ? ($slug === 'gst-certificate' ? 'GST registration document' : 'Document preview — confirm validity and scope') : (in_array($slug, ['gst-certificate','gpcb','tan-certificate','quality-management','iec'], true) ? 'Document not uploaded' : 'Illustrative sample')) ?></span></figcaption><p class="doc-detail"><?= htmlspecialchars(['tan-certificate'=>'Tax Deduction and Collection Account Number (TAN) registration document for business verification.','gpcb'=>'Environmental documentation issued by the Gujarat Pollution Control Board. Confirm current validity and scope.','gst-certificate'=>'GST registration document for business identification and supplier verification.','quality-management'=>'Confirm the required standard, issuing body, validity and manufacturing site scope.','iec'=>'Importer-Exporter Code certificate issued by the Directorate General of Foreign Trade (DGFT), Government of India. Issued 28 November 2024; verify current details with DGFT.','material-test'=>'Specify material grade, heat or batch identification and required chemical or mechanical test results.','dimensional-inspection'=>'Identify drawing revision, critical dimensions, tolerances and required inspection format.','lot-traceability'=>'Agree the lot identification and records linking components to material and production batches.'][$slug]) ?></p>
            <?php if ($pdf !== '' || ($slug !== 'gpcb' && $preview !== '')): ?><a class="btn btn-outline doc-open" <?= $pdf !== '' ? 'data-pdf="1"' : '' ?> href="<?= htmlspecialchars($pdf ?: $preview, ENT_QUOTES) ?>">View Certificate ↗</a><?php endif; ?>
</figure>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>Documents to request</h2></div><div class="check-panel"><ul class="check-list"><li>Certificate type, issuing body and site scope required</li><li>Material certification and lot traceability</li><li>Dimensional or test report requirements</li><li>Document language and delivery stage</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
<dialog id="doc-viewer" aria-label="Document preview"><div class="doc-toolbar"><button type="button" id="doc-zoom">Zoom +</button><a id="doc-full" target="_blank" rel="noopener" hidden>Open PDF ↗</a><a id="doc-download" download>Download</a><button type="button" id="doc-close" autofocus>Close ×</button></div><div class="doc-scroll"><img id="doc-image" alt="Document preview"><iframe id="doc-pdf" title="PDF certificate viewer" hidden style="width:100%;height:70vh;border:0"></iframe></div></dialog>
<style>
.utf-docs .document-cover .doc-open{display:block;width:100%;height:100%;cursor:zoom-in}.utf-docs .document-card>.doc-open{margin:auto 10px 12px;padding:10px 6px;font-size:13px;display:flex;justify-content:center;align-items:center;min-height:48px}#doc-viewer{position:fixed;inset:0;margin:auto;width:min(1000px,94vw);max-height:90vh;padding:0;border:1px solid #171714;background:#f3f0e9;color:#171714;z-index:9999}#doc-viewer::backdrop{background:rgba(0,0,0,.8)}.doc-toolbar{display:flex;justify-content:flex-end;gap:10px;padding:12px;background:#171714;flex-wrap:wrap}.doc-toolbar button,.doc-toolbar a{background:#fa8f2f;color:#171714;border:0;padding:10px 16px;font:inherit;cursor:pointer;text-decoration:none}.doc-scroll{overflow:auto;max-height:75vh;padding:12px;text-align:center}#doc-image{display:block;width:auto;max-width:100%;height:auto;margin:auto}#doc-image.zoomed{width:180%;max-width:none}
</style>
<script>
(()=>{const d=document.getElementById('doc-viewer'),img=document.getElementById('doc-image'),zoom=document.getElementById('doc-zoom'),download=document.getElementById('doc-download');if(!d||typeof d.showModal!=='function')return;document.querySelectorAll('.utf-docs .doc-open').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();const pdf=document.getElementById('doc-pdf'),full=document.getElementById('doc-full'),isPdf=a.dataset.pdf==='1';pdf.hidden=!isPdf;pdf.style.display=isPdf?'block':'none';img.style.display=isPdf?'none':'block';zoom.hidden=isPdf;full.hidden=!isPdf;full.style.display=isPdf?'inline-block':'none';if(isPdf){pdf.src=a.href;full.href=a.href;}else{pdf.removeAttribute('src');img.src=a.href;}img.classList.remove('zoomed');zoom.textContent='Zoom +';download.href=a.href;d.showModal();}));zoom.addEventListener('click',()=>{zoom.textContent=img.classList.toggle('zoomed')?'Zoom −':'Zoom +';});document.getElementById('doc-close').addEventListener('click',()=>d.close());d.addEventListener('close',()=>document.getElementById('doc-pdf').removeAttribute('src'));d.addEventListener('click',e=>{if(e.target===d)d.close();});})();
</script></main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
