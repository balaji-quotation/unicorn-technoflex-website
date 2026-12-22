<?php
$title = 'Customer Portal | Unicorn Technoflex';
$description = 'Customer support, quotation requests, engineering drawing submissions and quality documents for Unicorn Technoflex manufacturing partners.';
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
.utf-login .login-panel button{width:100%;justify-content:center;opacity:1;cursor:pointer}
.utf-login .login-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}
.utf-login .login-status{display:inline-block;border:1px solid #a49c8e;padding:6px 12px;font-size:13px;font-weight:600}
.utf-login .login-copy p{max-width:580px;line-height:1.7}
@media(max-width:800px){.utf-login .login-grid{grid-template-columns:1fr;gap:28px}.utf-login .page-hero{padding:24px 0 40px}}
.utf-login .portal-services{display:grid;gap:0;margin:24px 0}.utf-login .portal-services a{display:block;padding:16px 0;border-bottom:1px solid #b8b6aa;text-decoration:none;color:inherit}.utf-login .portal-services a strong{display:block;font-size:18px}.utf-login .portal-services a span{display:block;font-size:14px;margin-top:5px}.utf-login .portal-services a:hover strong{color:#b86518}
.utf-login #portal-message{color:#a51e22;background:#fff0ef;border:1px solid #d99a98;padding:12px;font-size:14px;margin:12px 0}
</style>
<main class="utf-login"><section class="page-hero grid-paper"><div class="container"><div class="breadcrumb"><a href="index.php">Home</a> / Login</div>
<div class="login-grid"><div class="login-copy"><span class="eyebrow">Customer portal</span><h1>WELCOME TO <span style="color:#fa8f2f">UNICORN TECHNOFLEX.</span></h1><p>A dedicated point of contact for our customers and manufacturing partners. Connect with our team for technical requirements, quotations and order-related assistance.</p><p>For quotation requests, drawing submissions or existing order enquiries, please contact our team directly.</p><div class="login-actions"><a href="request-quote.php" class="btn btn-orange">Request a Quote ↗</a><a href="contact.php" class="btn btn-outline">Contact us →</a></div></div>
<div class="login-panel"><span class="eyebrow">Customer portal</span><h2>Customer Login</h2><p>Account access is managed by our customer support team.</p><fieldset><label for="demo-email">Email address</label><input id="demo-email" type="email" placeholder="Your work email" autocomplete="off"><label for="demo-password">Password</label><input id="demo-password" type="password" placeholder="Password" autocomplete="off"><button type="button" class="btn btn-orange" onclick="document.getElementById('demo-password').value='';document.getElementById('portal-message').hidden=false">SIGN IN ↗</button></fieldset><p id="portal-message" role="status" hidden>Unable to sign in. Please contact customer support.</p><p><a href="contact.php">Request account access →</a></p><p>Need assistance? <a href="mailto:kishan@unicorntechnoflex.com">Email our team</a>.</p></div></div></div></section></main>
<?php require $common . 'footer.php'; ?>
</body></html>