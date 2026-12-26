<footer class="footer">
  <div class="container footer-about footer-identity">
      <a class="brand footer-brand" href="<?= $base ?>index.php" aria-label="Unicorn Technoflex home">
        <img class="brand-logo" src="<?= $base ?>assets/img/unicorn_lightlogo.png" <?php $utfLogoSize = @getimagesize(dirname(__DIR__) . '/assets/img/unicorn_lightlogo.png'); if ($utfLogoSize !== false): ?>width="<?= (int) $utfLogoSize[0] ?>" height="<?= (int) $utfLogoSize[1] ?>"<?php endif; ?> alt="Unicorn Technoflex">
      </a>
      <p>Established in 2012, Unicorn Technoflex develops and supplies custom metal components to customer drawings. Our manufacturing capabilities in Gondal, Gujarat, India include investment casting, sand casting, forging, CNC/VMC/HMC machining and laboratory inspection.</p>
      <div class="utf-footer-certificates" aria-label="Company certificates">
        <?php foreach ([
          ['Gujarat Pollution Control Board Certificate','unicorn_technoflex_certificate_gujarat_pollution_control_board.pdf','GPCB'],
          ['ISO Certificate','unicorn_iso_certificate.webp','ISO']
        ] as [$certTitle,$certFile,$certLabel]): 
          ?>
        <a class="utf-footer-cert" href="<?= $base ?>quality/certificates-documents.php">
          <svg width="40" height="40" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M10 4h20l8 8v15M30 4v9h8M10 4v36h14M16 17h16M16 23h12"/><circle cx="33" cy="31" r="7"/><path d="m28 36-2 9 7-4 7 4-2-9"/></svg>
          <span><strong><?= htmlspecialchars($certLabel) ?></strong><small><?= htmlspecialchars($certTitle) ?> ↗</small></span>
        </a>
        <?php endforeach; ?>
      </div>
  </div>
  <style>.footer .footer-identity{display:grid;grid-template-columns:minmax(0, .8fr) minmax(0,1.15fr) minmax(0,1.65fr);align-items:center;gap:32px}.footer .footer-identity>p{max-width:none}.utf-footer-certificates{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.utf-footer-cert{display:flex;align-items:center;gap:12px;padding:16px;border:1px solid #55554f;color:#fff;text-decoration:none;min-width:0}.utf-footer-cert svg{color:#fa8f2f;flex-shrink:0}.utf-footer-cert strong,.utf-footer-cert small{display:block}.utf-footer-cert small{font-size:12px;line-height:1.5;color:#ddd}.utf-footer-cert:hover,.utf-footer-cert:focus-visible{border-color:#fa8f2f}.utf-footer-cert:hover strong{color:#fa8f2f}@media(max-width:1000px){.footer .footer-identity{grid-template-columns:1fr 2fr}.utf-footer-certificates{grid-column:1/-1}}@media(max-width:600px){.footer .footer-identity,.utf-footer-certificates{grid-template-columns:1fr}}.footer .utf-expanded-footer{grid-template-columns:minmax(0,1.4fr) repeat(4,minmax(0,1fr)) minmax(0,1.15fr);gap:20px}.footer .utf-expanded-footer>*{min-width:0}.footer .utf-expanded-footer .footer-contact a{overflow-wrap:anywhere}.footer .footer-enquiry-note{margin-top:16px;line-height:1.6}@media(max-width:1100px){.footer .utf-expanded-footer{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.footer .utf-expanded-footer{grid-template-columns:1fr}}</style>
  <div class="container footer-grid utf-expanded-footer">
    <section aria-labelledby="footer-contact-title">
      <h2 class="footer-title" id="footer-contact-title">Contact Us</h2>
      <address class="footer-contact">
        <a href="https://www.google.com/maps/search/?api=1&amp;query=Unicorn+Technoflex%2C+Gondal%2C+Gujarat%2C+India" target="_blank" rel="noopener noreferrer"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Plot No. 74, 75, Rolex Industrial Park,<br>NH 27, Bhojpara, Gujarat 360311, India</span></a>
        <a href="tel:+919727201111"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/></svg><span>+91 97272 01111</span></a>
        <a href="mailto:kishan@unicorntechnoflex.com"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m3 6 9 7 9-7"/></svg><span>kishan@unicorntechnoflex.com</span></a>
      </address>
      <div class="footer-social">
        <a href="https://www.linkedin.com/in/unicorntechnoflex/" aria-label="Unicorn Technoflex on LinkedIn" title="LinkedIn"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 9h4v12H3zM10 9h4v1.7C15 9.3 16 9 17.5 9c3 0 4.5 1.8 4.5 5.2V21h-4v-6.1c0-1.7-.5-2.6-1.8-2.6-1.5 0-2.2 1-2.2 2.6V21h-4z"/><circle cx="5" cy="5" r="2.2"/></svg></a>
        <a href="https://www.facebook.com/unicorntechnoflex" aria-label="Unicorn Technoflex on Facebook" title="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 22v-9h3l.6-3.5H14V7.3c0-1 .4-1.8 1.8-1.8H18V2.3a17 17 0 0 0-2.9-.3C12.2 2 10 3.8 10 7v2.5H7V13h3v9z"/></svg></a>
        <a href="https://wa.me/919727201111" aria-label="Unicorn Technoflex on WhatsApp" title="WhatsApp"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.8" d="M21 11.6a9 9 0 0 1-13.2 8L3 21l1.3-4.6A9 9 0 1 1 21 11.6Z"/><path d="m8.5 6.8 1.4 2.8-.9 1.2c.8 1.6 2 2.8 3.7 3.6l1.2-1 2.8 1.3c-.2 1.6-1 2.5-2.6 2.3-3.9-.7-7.8-4.5-8.2-8.3-.1-1.2 1-2.2 2.6-1.9Z"/></svg></a>
      </div>
    </section>
    <nav class="footer-links" aria-label="Footer company links">
      <h2 class="footer-title">Our Company</h2>
      <a href="<?= $base ?>company/about.php">About us</a>
      <a href="<?= $base ?>company/company-history.php">Our history</a>
      <a href="<?= $base ?>company/corporate-responsibility.php">Corporate responsibility</a>
      <a href="<?= $base ?>company/local-community.php">Our local community</a>
      <a href="<?= $base ?>company/facilities-machinery.php">Facilities &amp; machinery</a>
      <a href="<?= $base ?>company/join-us.php">Careers</a>
      <a href="<?= $base ?>blog/">News and Events</a>
    </nav>
    <nav class="footer-links" aria-label="Footer manufacturing links">
      <h2 class="footer-title">Our Capabilities</h2>
      <?php foreach (require __DIR__ . '/manufacturing-capabilities.php' as [$label, $monthly, $path]): ?>
        <a href="<?= $base . $path ?>"><?= htmlspecialchars($label) ?><?= $monthly !== null ? ' · ' . $monthly . ' MT/month' : '' ?></a>
      <?php endforeach; ?>
      <a href="<?= $base ?>company/facilities-machinery.php">View facilities &amp; capacity →</a>
      <a href="<?= $base ?>index.php#products">Product catalogue</a>
    </nav>
    <nav class="footer-links" aria-label="Footer product links">
      <h2 class="footer-title">Our Products</h2>
      <?php require_once __DIR__ . '/product-categories.php'; ?>
      <?php foreach ($productFamilies as $slug => [$name]): ?>
        <a href="<?= $base ?>products/<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>.php"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></a>
      <?php endforeach; ?>
    </nav>
    <nav class="footer-links" aria-label="Footer buyer resources">
      <h2 class="footer-title">Buyer Resources</h2>
      <a href="<?= $base ?>company/part-development.php">Component development</a>
      <a href="<?= $base ?>resources/part-development-guide.php">Part development guide</a>
      <a href="<?= $base ?>resources/case-studies.php">Case studies</a>
      <a href="<?= $base ?>quality/quality-inspection.php">Quality &amp; inspection</a>
      <a href="<?= $base ?>resources/drawing-submission-guide.php">Drawing submission guide</a>
      <a href="<?= $base ?>resources/faq.php">Buyer FAQs</a>
      <a href="<?= $base ?>contact.php">Contact our team</a>
      <a href="<?= $base ?>sitemap.php">Sitemap</a>
    </nav>
    <div class="footer-cta">
      <h2 class="footer-title">Quality Documents</h2>
      <a class="footer-document" href="<?= $base ?>quality/certificates-documents.php">
        <svg width="36" height="42" viewBox="0 0 36 42" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
          <path d="M23 2H4v34h13M23 2l9 9v8M23 2v9h9M9 15h14M9 20h9"/>
          <circle cx="25" cy="26" r="6"/><path d="m21 31-2 9 6-4 5 4-1-9"/>
        </svg>
        <span><strong>Certificates &amp; Reports</strong><small>Request records for your part and manufacturing site.</small></span>
      </a>
      <a class="btn btn-orange" href="<?= $base ?>request-quote.php">Request a Quote <b aria-hidden="true">↗</b></a>
      <p class="footer-enquiry-note">Have a custom component requirement? Share your drawing, material grade and expected quantity for a manufacturing review.</p>
    </div>
  </div>
  <div class="container footer-bottom">
    <span>© <span data-year>2026</span> Unicorn Technoflex</span>
    <a href="<?= $base ?>privacy-policy.php">Privacy Policy</a>
    <a href="<?= $base ?>terms-conditions.php">Terms &amp; Conditions</a>
    <button type="button" class="cookie-link" data-cookie-settings>Cookie settings</button>
    <a href="#top">Back to top ↑</a>
  </div>
</footer>

<details class="whatsapp-widget notranslate" translate="no">
  <summary class="whatsapp-contact">Enquiry chat</summary>
  <section class="whatsapp-panel" aria-label="Quotation assistant">
    <strong>Unicorn Technoflex · Quotation assistant</strong>
    <div class="enquiry-log" role="log" aria-label="Conversation">
      <p>Which component would you like us to quote? A part name or drawing number is enough to begin.</p>
    </div>
    <form class="enquiry-answer" hidden>
      <label for="enquiry-reply">Your reply</label>
      <input id="enquiry-reply" maxlength="250" required autocomplete="off">
      <button type="submit">Reply</button>
    </form>
    <form class="enquiry-contact" action="<?= $base ?>send-enquiry.php" method="post" hidden>
      <div hidden aria-hidden="true"><label>Leave this field blank <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off"></label></div>
      <label>Your name<input name="name" autocomplete="name" maxlength="120" required></label>
      <label>Work email<input type="email" name="email" autocomplete="email" maxlength="254" required></label>
      <button type="submit">Send enquiry to Unicorn Technoflex</button>
    </form>
    <p class="enquiry-status" role="status"></p>
    <form class="enquiry-review" method="post" action="<?= $base ?>request-quote.php#quoteForm">
      <button type="submit">Open quotation form</button>
    </form>
    <a href="https://wa.me/919727201111" target="_blank" rel="noopener noreferrer">Talk to Kishan on WhatsApp ↗</a>
  </section>
</details>

<?php include __DIR__ . '/visitor-settings.php'; ?>
