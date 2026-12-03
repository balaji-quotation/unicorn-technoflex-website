<dialog id="site-language" class="visit-dialog lang-panel notranslate" aria-labelledby="language-title">
  <form method="dialog"><button class="visit-close" aria-label="Close language settings">×</button></form>
  <h2 id="language-title">Website language</h2>
  <p>Read this page in your preferred language. Translations are provided by Google.</p>
  <div id="language-options"></div>
  <p id="translation-status" role="status"></p>
  <div id="site-translate" hidden></div>
</dialog>
<dialog id="site-cookies" class="visit-dialog cookie-panel" aria-labelledby="cookie-title">
  <h2 id="cookie-title">Our website uses cookies</h2>
  <p>We remember your cookie choice on this device. You can also allow Facebook posts to appear on our company updates page.<?php if (!empty($localPixelPreview)): ?> On localhost you can preview the advertising setting without sending visits to Meta.<?php elseif (!empty($pixelEnabled)): ?> With advertising cookies enabled, Meta can use your visit to show Unicorn Technoflex ads on Facebook or Instagram.<?php endif; ?></p>
  <div id="cookie-choices">
    <button type="button" data-choice="all">Accept all cookies</button>
    <button type="button" data-choice="necessary">Allow only necessary</button>
    <button type="button" data-manage>Manage cookies</button>
  </div>
  <div id="cookie-details" hidden>
    <p><strong>Necessary</strong> · Always active<br>Remembers your privacy choice.</p>
    <label><input id="social-permission" type="checkbox"> Allow embedded Facebook posts</label>
    <?php if (!empty($pixelEnabled) || !empty($localPixelPreview)): ?>
    <label><input id="ads-permission" type="checkbox"> Allow Meta advertising cookies</label>
    <?php endif; ?>
    <?php if (!empty($localPixelPreview)): ?>
    <p id="local-pixel-preview" role="status"></p>
    <?php endif; ?>
    <button type="button" data-save>Save preferences</button>
  </div>
</dialog>
