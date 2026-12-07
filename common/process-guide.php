<?php
$processPhoto = static function (string $prefix, string $slot, string $label): void
{
    $stem = 'assets/img/processes/' . $prefix . '-' . $slot;
    $source = '';
    foreach (['jpg', 'webp', 'png', 'jpeg'] as $format) {
        if (is_file(dirname(__DIR__) . '/' . $stem . '.' . $format)) {
            $source = '../' . $stem . '.' . $format;
            break;
        }
    }
    ?>
    <div class="casting-frame"<?= $source === '' ? ' aria-hidden="true"' : '' ?>>
      <?php if ($source !== ''): ?>
        <img src="<?= htmlspecialchars($source, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($label, ENT_QUOTES) ?>" loading="<?= $slot === 'hero' ? 'eager' : 'lazy' ?>">
      <?php endif; ?>
    </div>
    <?php
};
?>
<section class="page-hero grid-paper">
  <div class="container casting-intro">
    <div class="page-hero-copy">
      <div class="breadcrumb"><a href="../index.php">Home</a> / <?= $processName ?></div>
      <span class="eyebrow">Manufacturing process</span>
      <h1><?= $processName ?></h1>
      <p><?= $overview ?></p>
      <div class="hero-actions">
        <a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a>
        <a class="btn btn-outline" href="#casting-steps">See the process ↓</a>
      </div>
    </div>
    <?php $processPhoto($photoPrefix, 'hero', $processName . ' facility'); ?>
  </div>
</section>
<section class="section" id="casting-steps">
  <div class="container">
    <div class="section-heading">
      <div><span class="eyebrow">Step by step</span><h2><?= $processHeading ?></h2></div>
      <p><?= $processIntro ?></p>
    </div>
    <ol class="casting-sequence">
      <?php foreach ($steps as $index => [$heading, $detail]): ?>
        <?php $number = sprintf('%02d', $index + 1); ?>
        <li>
          <?php $processPhoto($photoPrefix, 'step-' . $number, $heading); ?>
          <div class="casting-step-copy">
            <span class="casting-number" aria-hidden="true"><?= $number ?></span>
            <div><h3><?= $heading ?></h3><p><?= $detail ?></p></div>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
