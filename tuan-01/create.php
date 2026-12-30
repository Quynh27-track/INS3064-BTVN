<?php
$phim = ['Mưa', 'Nắng'];
$moi = trim($_POST['ten'] ?? '');
if ($moi !== '') {
    $phim[] = $moi;
}
?>
<!doctype html><html lang="vi"><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CineClub</title>
<style>body{font:1.3rem/1.6 system-ui;margin:6%}li{padding:8px}input,button{font:inherit;max-width:100%;box-sizing:border-box}</style>
<h1>CineClub</h1>
<form method="post">
  <label for="ten">Tên phim</label>
  <input id="ten" name="ten">
  <button>Thêm phim</button>
</form>
<?php if (isset($_POST['ten']) && $moi === '') echo '<p>Hãy nhập tên phim.</p>'; ?>
<ul>
<?php foreach ($phim as $ten) { ?>
  <li><?= htmlspecialchars($ten, ENT_QUOTES, 'UTF-8') ?></li>
<?php } ?>
</ul>
</html>
