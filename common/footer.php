<footer class="footer">
      <div class="container footer-grid">
        <div class="footer-about">
          <a class="brand footer-brand" href="<?= $base ?>index.php">
            <span class="brand-symbol">U</span>
            <span class="brand-copy">
              <strong>UNICORN<span>TECHNOFLEX</span>
              </strong>
            </span>
          </a>
          <p>Custom metal components reviewed against your drawing, material specification and supply requirements.</p>
        </div>
        <div>
          <h3>Explore</h3>
          <a href="<?= $base ?>company/about.php">Company</a>
          <a href="<?= $base ?>processes/investment-casting.php">Processes</a>
          <a href="<?= $base ?>products/camlock-couplings.php">Products</a>
          <a href="<?= $base ?>industries/automotive.php">Industries</a>
        </div>
        <div>
          <h3>Resources</h3>
          <a href="<?= $base ?>quality/quality-inspection.php">Quality &amp; Inspection</a>
          <a href="<?= $base ?>resources/drawing-submission-guide.php">Drawing guide</a>
          <a href="<?= $base ?>resources/faq.php">FAQs</a>
          <a href="<?= $base ?>contact.php">Contact</a>
        </div>
        <div class="footer-cta">
          <span class="eyebrow">Have a component drawing?</span>
          <h3>Start a manufacturing review.</h3>
          <a class="btn btn-orange" href="<?= $base ?>request-quote.php">Request a Quote <b>↗</b>
          </a>
        </div>
      </div>
      <div class="container footer-bottom">
        <span>© <span data-year>2026</span> Unicorn Technoflex</span>
        <span>India · Custom metal components</span>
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
