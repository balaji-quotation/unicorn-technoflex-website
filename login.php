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
<style>
.utf-login .page-hero{min-height:0;padding:40px 0 64px}
.utf-login .login-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:clamp(28px,5vw,72px);align-items:center;margin-top:30px}
.utf-login h1{font-size:clamp(42px,5vw,76px);margin:16px 0}
.utf-login .login-panel{padding:clamp(24px,4vw,48px);border:1px solid #171714;background:#f3f0e9;box-shadow:6px 6px #fa8f2f;min-width:0}
.utf-login .login-panel h2{font-family:var(--display);font-size:36px;margin:12px 0}
.utf-login .login-panel fieldset{border:0;padding:0;margin:24px 0;min-width:0}
.utf-login .login-panel label{display:block;font-weight:600}
.utf-login .login-panel input{display:block;width:100%;padding:14px;margin:8px 0 18px;box-sizing:border-box;border:1px solid #aaa;background:#fff}
.utf-login .login-panel button{width:100%;justify-content:center;opacity:.65;cursor:not-allowed}
.utf-login .login-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}
.utf-login .login-status{display:inline-block;border:1px solid #a49c8e;padding:6px 12px;font-size:13px;font-weight:600}
.utf-login .login-copy p{max-width:580px;line-height:1.7}
@media(max-width:800px){.utf-login .login-grid{grid-template-columns:1fr;gap:28px}.utf-login .page-hero{padding:24px 0 40px}}
</style>
<main class="utf-login"><section class="page-hero grid-paper"><div class="container"><div class="breadcrumb"><a href="index.php">Home</a> / Login</div>
<div class="login-grid"><div class="login-copy"><span class="eyebrow">Customer portal</span><h1>WELCOME TO <span style="color:#fa8f2f">UNICORN TECHNOFLEX.</span></h1><p>We are preparing an online customer portal for our manufacturing partners. Account access is not yet available.</p><p>For quotation requests, drawing submissions or existing order enquiries, please contact our team directly.</p><div class="login-actions"><a href="request-quote.php" class="btn btn-orange">Request a Quote ↗</a><a href="contact.php" class="btn btn-outline">Contact us →</a></div></div>
<div class="login-panel"><span class="login-status">Coming soon</span><h2>Customer Login</h2><p>Online sign-in is currently unavailable.</p><fieldset disabled><label for="demo-email">Email address</label><input id="demo-email" type="email" placeholder="Your work email" autocomplete="off"><label for="demo-password">Password</label><input id="demo-password" type="password" placeholder="Password" autocomplete="off"><button type="button" class="btn btn-orange" disabled>Login — Coming soon</button></fieldset><p>Need assistance? <a href="mailto:kishan@unicorntechnoflex.com">Email our team</a>.</p></div></div></div></section></main>
<?php require $common . 'footer.php'; ?>
</body></html>