<?php
$title = 'Login | Unicorn Technoflex';
$description = 'Customer portal coming soon.';
$canonicalPath = 'login.php';
$base = './';
$common = __DIR__ . '/common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
<?php require $common . 'header.php'; ?>
<main><section class="page-hero grid-paper"><div class="container"><div class="breadcrumb"><a href="index.php">Home</a> / Login</div><div style="max-width:620px;margin:40px auto;padding:clamp(24px,5vw,55px);border:1px solid #171714;box-shadow:8px 8px #fa8f2f;background:#f3f0e9"><span class="eyebrow">Customer portal</span><h1 style="font-size:clamp(42px,5vw,72px)">Login</h1><p>Our customer portal is coming soon. Online account access is not yet available.</p><fieldset disabled style="border:0;padding:0;margin:24px 0"><label for="demo-email">Email address</label><input id="demo-email" type="email" placeholder="Email address" style="display:block;width:100%;padding:14px;margin:8px 0 18px;box-sizing:border-box"><label for="demo-password">Password</label><input id="demo-password" type="password" placeholder="Password" style="display:block;width:100%;padding:14px;margin:8px 0 18px;box-sizing:border-box"><button type="button" class="btn btn-orange" disabled>Login — Coming soon</button></fieldset><a href="contact.php" class="btn btn-outline">Contact us →</a></div></div></section></main>
<?php require $common . 'footer.php'; ?>
</body></html>