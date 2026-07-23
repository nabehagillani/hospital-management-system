<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Access Denied · <?= defined('APP_NAME') ? APP_NAME : 'HMS' ?></title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
<style>
body{font-family:'Inter',sans-serif;background:#0B2E2B;color:#fff;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;text-align:center;}
h1{font-family:'Outfit',sans-serif;font-size:5rem;margin:0;color:#17A691;}
p{color:#AEDBCF;}
a{color:#17A691;font-weight:600;}
</style>
</head>
<body>
<div>
  <h1>403</h1>
  <p>You don't have permission to access this page.</p>
  <a href="<?= defined('APP_URL') ? APP_URL : '/' ?>/login">Return to login</a>
</div>
</body>
</html>
