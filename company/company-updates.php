<?php
$title = 'Company Updates | Unicorn Technoflex';
$description = 'Read posts from the official Unicorn Technoflex Facebook page and contact the team about a featured component.';
$canonicalPath = 'company/company-updates.php';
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
      <div class="container">
        <div class="page-hero-copy">
          <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="about.php">Company</a> / Company Updates</div>
          <h1>Company Updates</h1>
          <p>Read Unicorn Technoflex’s public posts below, or open the original Facebook page for captions, dates and photographs.</p>
          <a class="btn btn-outline" href="https://www.facebook.com/unicorntechnoflex">View original Facebook posts ↗</a>
        </div>
        
      </div>
    </section>

    <section class="section section-paper">
      <div class="container split-section">
        <div class="section-heading"><div><span class="eyebrow">From Unicorn Technoflex</span><h2>Company posts</h2>
          <p>Interested in a part you saw in a post? Include its link with your drawing so our team can identify the component.</p>
          <a class="btn btn-outline" href="../request-quote.php">Discuss a component →</a></div>
        </div>
        <div>
          <p id="social-placeholder">To view the Facebook timeline here, allow social media in <button type="button" class="social-settings" data-cookie-settings>Cookie settings</button>.</p>
          <iframe title="Unicorn Technoflex public Facebook timeline" width="500" height="620" style="width:100%;max-width:500px;border:0" loading="lazy" hidden data-social-src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Funicorntechnoflex&amp;tabs=timeline&amp;width=500&amp;height=620&amp;adapt_container_width=true"></iframe>
          <p><a href="https://www.facebook.com/unicorntechnoflex">Read the timeline on Facebook ↗</a></p>
        </div>
      </div>
    </section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
