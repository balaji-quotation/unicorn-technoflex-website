<style>
.feature-grid.process-cards.utf-capability-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
@media (max-width: 1000px) {
  .feature-grid.process-cards.utf-capability-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 600px) {
  .feature-grid.process-cards.utf-capability-grid { grid-template-columns: minmax(0, 1fr); }
}
</style>
<div class="feature-grid process-cards utf-capability-grid">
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
