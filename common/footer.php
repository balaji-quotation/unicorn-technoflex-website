<footer class="footer">
  <div class="container footer-grid">
    <div class="footer-about">
      <a class="brand footer-brand" href="<?= $base ?>index.php" aria-label="Unicorn Technoflex home">
        <img class="brand-logo" src="<?= $base ?>assets/img/unicorn_lightlogo.png" alt="Unicorn Technoflex">
      </a>
      <p>Custom cast, forged and machined components to your drawing.</p>
      <address class="footer-contact">
        <span>Gujarat, India</span>
        <a href="mailto:kishan@unicorntechnoflex.com">kishan@unicorntechnoflex.com</a>
        <a href="https://wa.me/919727201111">WhatsApp +91 97272 01111</a>
      </address>
    </div>
    <nav class="footer-links" aria-label="Footer manufacturing links">
      <h3>Manufacturing</h3>
      <a href="<?= $base ?>processes/investment-casting.php">Investment casting</a>
      <a href="<?= $base ?>processes/sand-casting.php">Sand casting</a>
      <a href="<?= $base ?>processes/forging.php">Forging</a>
      <a href="<?= $base ?>processes/machining.php">Machining</a>
      <a href="<?= $base ?>index.php#products">Product catalogue</a>
    </nav>
    <nav class="footer-links" aria-label="Footer buyer resources">
      <h3>Buyer resources</h3>
      <a href="<?= $base ?>company/about.php">About the company</a>
      <a href="<?= $base ?>quality/quality-inspection.php">Quality &amp; inspection</a>
      <a href="<?= $base ?>resources/drawing-submission-guide.php">Drawing submission guide</a>
      <a href="<?= $base ?>resources/faq.php">Buyer FAQs</a>
      <a href="<?= $base ?>contact.php">Contact our team</a>
    </nav>
    <div class="footer-cta">
      <a class="footer-document" href="<?= $base ?>quality/certificates-documents.php">
        <svg width="36" height="42" viewBox="0 0 36 42" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
          <path d="M23 2H4v34h13M23 2l9 9v8M23 2v9h9M9 15h14M9 20h9"/>
          <circle cx="25" cy="26" r="6"/><path d="m21 31-2 9 6-4 5 4-1-9"/>
        </svg>
        <span><strong>Certificates &amp; documents</strong><small>Request records for your part and manufacturing site.</small></span>
      </a>
      <a class="btn btn-orange" href="<?= $base ?>request-quote.php">Request a Quote <b aria-hidden="true">↗</b></a>
    </div>
  </div>
  <div class="container footer-bottom">
    <span>© <span data-year>2026</span> Unicorn Technoflex</span>
    <a href="#top">Back to top ↑</a>
  </div>
</footer>

<details class="whatsapp-widget">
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
