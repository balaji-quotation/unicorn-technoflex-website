<div class="feature-grid process-cards">
  <?php foreach (require __DIR__ . '/manufacturing-capabilities.php' as [$label, $monthly, $path, $detail]): ?>
    <a class="feature-card" href="<?= $base . $path ?>">
      <div class="feature-copy">
        <h3><?= htmlspecialchars($label) ?></h3>
        <?php if ($monthly !== null): ?><strong><?= $monthly ?> MT/month</strong><?php endif; ?>
        <p><?= $detail ?></p>
        <span class="process-link">Explore capability →</span>
      </div>
    </a>
  <?php endforeach; ?>
</div>
