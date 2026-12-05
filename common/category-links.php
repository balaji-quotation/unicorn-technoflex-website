<nav class="category-links" aria-label="Product categories">
  <?php foreach ($productCategories as $slug => [$name]): ?>
    <a href="<?= $base ?>products/category.php?type=<?= $slug ?>"<?= ($categorySlug ?? '') === $slug ? ' aria-current="page"' : '' ?>>
      <span aria-hidden="true">+</span><?= htmlspecialchars($name) ?>
    </a>
  <?php endforeach; ?>
</nav>
