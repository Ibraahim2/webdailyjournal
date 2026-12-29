<?php
session_start();
if (!isset($_SESSION["username"])) { header("Location: login.php"); exit; }
require_once "koneksi.php";
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
$rows = [];
$result = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
if ($result) { while ($r = $result->fetch_assoc()) $rows[] = $r; }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Gallery | My Daily Journal</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-dark text-light"><nav class="navbar navbar-dark bg-black px-4"><a class="navbar-brand" href="dashboard.php">My Daily Journal</a><a class="btn btn-outline-light" href="logout.php">Logout</a></nav>
<main class="container py-5"><h1>Gallery</h1><p>Daftar foto galeri.</p><div class="row g-3">
<?php foreach($rows as $r): $file=basename($r["foto"] ?? $r["gambar"] ?? ""); ?>
<div class="col-6 col-md-4"><div class="card bg-secondary text-white h-100">
<?php if($file && is_file(__DIR__."/img/".$file)): ?><img class="card-img-top" src="img/<?=e($file)?>" alt="Foto"><?php endif; ?>
<div class="card-body"><h5><?=e($r["judul"] ?? "Foto")?></h5><p><?=e($r["keterangan"] ?? "")?></p></div></div></div>
<?php endforeach; ?></div></main></body></html>