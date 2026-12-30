<?php
$phim = ['Mưa', 'Gió'];
?>
<!doctype html><html lang="vi"><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CineClub</title>
<style>body{font:1.3rem/1.6 system-ui;margin:6%}li{padding:8px}input,button{font:inherit;max-width:100%;box-sizing:border-box}</style>
<h1>CineClub</h1>
<ul>
<?php foreach ($phim as $ten) { ?>
  <li><?= htmlspecialchars($ten, ENT_QUOTES, 'UTF-8') ?></li>
<?php } ?>
</ul>
</html>