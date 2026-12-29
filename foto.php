<?php
session_start();
if (!isset($_SESSION["username"])) { header("Location: login.php"); exit; }
$folder = __DIR__ . "/img";
$files = is_dir($folder) ? array_values(array_filter(scandir($folder), function($f) use ($folder) {
    return $f !== "." && $f !== ".." && is_file($folder . "/" . $f) && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $f);
})) : [];
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Foto | My Daily Journal</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-dark text-light"><main class="container py-5"><div class="d-flex justify-content-between"><h1>Foto</h1><a class="btn btn-outline-light" href="dashboard.php">Dashboard</a></div>
<div class="row g-3"><?php foreach($files as $f): ?><div class="col-6 col-md-3"><img class="img-fluid rounded" src="img/<?=htmlspecialchars($f,ENT_QUOTES)?>" alt="Foto"><small class="d-block"><?=htmlspecialchars($f,ENT_QUOTES)?></small></div><?php endforeach; ?></div>
<?php if (!$files): ?><p>Belum ada foto di folder img.</p><?php endif; ?></main></body></html>