<?php require_once __DIR__ . '/product-categories.php'; ?>
<style>.utility .utility-right{display:flex;align-items:center;gap:0;margin-left:auto}.utility .utility-right>a{display:inline-flex;align-items:center;gap:8px;padding:12px 16px;color:inherit;text-decoration:none;white-space:nowrap}.utility .utility-right>a+a{border-left:1px solid #444}.utility .utility-location{display:inline-flex;align-items:center;gap:7px}.utility svg{width:17px;height:17px;fill:#fa8f2f;flex-shrink:0}.utility .utility-right>a:hover{color:#fa8f2f}@media(max-width:760px){.utility .utility-inner{flex-wrap:wrap;gap:4px}.utility .utility-right{margin-left:0;flex-wrap:wrap}.utility .utility-right>a{padding:8px}.utility .utility-location{display:none}}.utility .utility-icon{display:inline-flex!important;align-items:center;justify-content:center;width:20px;height:20px;min-width:20px;flex:0 0 20px;line-height:1;vertical-align:middle}.utility .utility-icon svg{display:block;width:20px;height:20px}.utility .utility-left>a,.utility .language-trigger{display:inline-flex;align-items:center;gap:8px}.utility .utility-right>a,.utility .utility-location{gap:8px}</style>
<style>
@media(max-width:1200px){
.site-header .navbar{padding-inline:16px;box-sizing:border-box}
.site-header .navbar .nav-area{background:#ebe8df;border-top:2px solid #fa8f2f;padding:12px 20px 20px;box-sizing:border-box}
.site-header .navbar .nav-links>a,.site-header .navbar .nav-group>summary{padding:14px 4px;min-height:44px;box-sizing:border-box;font-size:15px}
.site-header .navbar .nav-group>summary{display:flex;align-items:center;justify-content:space-between}
.site-header .navbar .nav-group[open]>summary{color:#a54d00}
.site-header .navbar .nav-drop{background:#f4f1ea;border-left:2px solid #fa8f2f;padding:4px 12px;box-sizing:border-box}
.site-header .navbar .nav-actions{gap:12px;align-items:center;padding-top:8px}
.site-header .navbar .quote-nav{flex:1;justify-content:center;min-height:48px}
.site-header .navbar .menu-toggle[aria-expanded="true"]{background:#fa8f2f}
}
@media(max-width:560px){
.utility .utility-inner{padding-inline:10px;justify-content:space-between;gap:4px}
.utility .utility-left{display:none}
.utility .utility-right{width:100%;justify-content:space-between;flex-wrap:wrap}
.utility .utility-right>a,.utility .language-trigger{padding:8px 5px;font-size:11px;gap:5px}
.utility .utility-icon,.utility .utility-icon svg{width:16px;height:16px;min-width:16px;flex-basis:16px}
}
@media(min-width:1201px){.site-header .navbar .nav-products .nav-drop{min-width:290px;max-height:65vh;overflow-y:auto}.site-header .navbar .nav-links{gap:clamp(4px,0.6vw,12px)}}
</style>
<div class="utility">
      <div class="container utility-inner">
        <div class="utility-left">
          <a href="<?= $base ?>contact.php"><span class="utility-icon notranslate" translate="no" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 5h18v14H3zM3 5l9 8 9-8" fill="none" stroke="#fa8f2f" stroke-width="2" stroke-linejoin="round"/></svg></span><span>GET IN TOUCH</span>
          </a>
          <span class="utility-location"><span class="utility-icon notranslate" translate="no" aria-hidden="true"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-7.2 8-13a8 8 0 1 0-16 0c0 5.8 8 13 8 13Z"/><circle cx="12" cy="9" r="2.5" fill="#101010"/></svg></span> <span>Gujarat, India · Custom metal components</span>
          </span>
        </div>
        <div class="utility-right"><a href="tel:+919727201111"><span class="utility-icon notranslate" translate="no" aria-hidden="true"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2 3 4c-2 7 10 19 17 17l2-3-5-4-3 3c-3-1-6-4-7-7l3-3Z"/></svg></span><span>+91 97272 01111</span></a><a href="<?= $base ?>login.php"><span class="utility-icon notranslate" translate="no" aria-hidden="true"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7" r="5"/><path d="M3 22v-3a9 9 0 0 1 18 0v3Z"/></svg></span><span>Login</span></a><button type="button" class="language-trigger notranslate" data-open-language title="Choose website language" aria-haspopup="dialog"><span class="utility-icon notranslate" translate="no" aria-hidden="true"><svg viewBox="0 0 24 24"><g fill="none" stroke="#fa8f2f" stroke-width="1.7"><circle cx="12" cy="12" r="10"/><ellipse cx="12" cy="12" rx="4.5" ry="10"/><path d="M2 12h20M4 6.5h16M4 17.5h16"/></g></svg></span> Language</button></div>
      </div>
    </div>
    <header class="site-header">
      <nav class="container navbar" aria-label="Main navigation">
        <a class="brand" href="<?= $base ?>index.php" aria-label="Unicorn Technoflex home">
  <img class="brand-logo"
       src="<?= $base ?>assets/img/unicornlogo.png"
       alt="Unicorn Technoflex">
</a>
        <button class="menu-toggle" id="menuToggle" aria-expanded="false" aria-controls="mainNav" aria-label="Open menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
        <div class="nav-area" id="mainNav">
          <div class="nav-links">
            <a class="nav-home" href="<?= $base ?>index.php">Home</a>
            <details class="nav-group">
              <summary>Company</summary>
              <div class="nav-drop">
                <a href="<?= $base ?>company/about.php">About</a>
                <a href="<?= $base ?>company/corporate-responsibility.php">Corporate Responsibility</a>
                <a href="<?= $base ?>company/company-history.php">Our History</a>
                <a href="<?= $base ?>company/local-community.php">Our Local Community</a>
                <a href="<?= $base ?>blog/">Company Updates</a>
                <a href="<?= $base ?>company/facilities-machinery.php">Facilities &amp; Capacity</a>
                <a href="<?= $base ?>company/part-development.php">How We Develop a Part</a>
                <a href="<?= $base ?>company/join-us.php">Careers</a>
              </div>
            </details>
            <details class="nav-group">
              <summary>Processes</summary>
              <div class="nav-drop">
                <a href="<?= $base ?>processes/investment-casting.php">Investment Casting</a>
                <a href="<?= $base ?>processes/sand-casting.php">Sand Casting</a>
                <a href="<?= $base ?>processes/shell-moulding.php">Shell Moulding</a>
                <a href="<?= $base ?>processes/no-bake-casting.php">No-Bake Casting</a>
                <a href="<?= $base ?>processes/forging.php">Forging</a>
                <a href="<?= $base ?>processes/machining.php">Machining</a>
              </div>
            </details>
            <details class="nav-group nav-products">
              <summary>Products</summary>
              <div class="nav-drop">
                <?php foreach ($productFamilies as $slug => [$name]): ?>
                  <a href="<?= $base ?>products/<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>.php"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></a>
                <?php endforeach; ?>
              </div>
            </details>
            <details class="nav-group">
              <summary>Industries</summary>
              <div class="nav-drop">
                <?php foreach ($productCategories as $slug => [$name]): ?>
                  <a href="<?= $base ?>products/category.php?type=<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></a>
                <?php endforeach; ?>
              </div>
            </details>
            <details class="nav-group">
              <summary>Quality</summary>
              <div class="nav-drop">
                <a href="<?= $base ?>quality/quality-inspection.php">Quality &amp; Inspection</a>
                <a href="<?= $base ?>quality/certificates-documents.php">Certificates &amp; Documents</a>
                <a href="<?= $base ?>quality/factory-audits.php">Factory Audits</a>
              </div>
            </details>
            <details class="nav-group">
              <summary>Resources</summary>
              <div class="nav-drop">
                <a href="<?= $base ?>resources/drawing-submission-guide.php">Drawing Submission Guide</a>
                <a href="<?= $base ?>resources/part-development-guide.php">Part Development Guide</a>
                <a href="<?= $base ?>resources/faq.php">Frequently Asked Questions</a>
                <a href="<?= $base ?>resources/case-studies.php">Case Studies</a>
              </div>
            </details>
            <a href="<?= $base ?>blog/">News</a>
            <a href="<?= $base ?>contact.php">Contact</a>
          </div>
          <div class="nav-actions">
            <button class="icon-btn" id="searchToggle" aria-label="Search website" aria-haspopup="dialog" aria-controls="searchPanel"><span class="search-icon" aria-hidden="true"></span></button>
            <a class="btn btn-orange quote-nav" href="<?= $base ?>request-quote.php">Request a Quote <b>↗</b>
            </a>
          </div>
        </div>
      </nav>
      <dialog class="search-panel" id="searchPanel" aria-labelledby="searchTitle" data-root="<?= $base ?>">
        <form method="dialog" class="search-heading">
          <h2 id="searchTitle">Search Unicorn Technoflex</h2>
          <button type="submit" aria-label="Close search">×</button>
        </form>
        <div class="search-field">
          <span class="search-icon" aria-hidden="true"></span>
          <input id="siteSearch" type="search" aria-label="Search the website" placeholder="Search parts, processes, FAQs…" autocomplete="off" autofocus>
        </div>
        <p id="searchStatus" role="status"></p>
        <div class="search-results" id="searchResults"></div>
      </dialog>
    </header>
