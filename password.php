<?php
session_start();
if (!isset($_SESSION["username"])) { header("Location: login.php"); exit; }
require_once "koneksi.php";
$msg = ""; $err = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $lama = $_POST["password_lama"] ?? "";
    $baru = $_POST["password_baru"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";
    if ($baru === "" || strlen($baru) < 6) $err = "Password baru minimal 6 karakter.";
    elseif ($baru !== $konfirmasi) $err = "Konfirmasi password tidak sama.";
    else {
        $user = $_SESSION["username"];
        $oldHash = md5($lama);
        $check = $conn->prepare("SELECT username FROM user WHERE username=? AND password=?");
        $check->bind_param("ss", $user, $oldHash); $check->execute();
        if ($check->get_result()->num_rows) {
            $newHash = md5($baru);
            $up = $conn->prepare("UPDATE user SET password=? WHERE username=?");
            $up->bind_param("ss", $newHash, $user);
            if ($up->execute()) $msg = "Password berhasil diubah."; else $err = "Password gagal diubah.";
            $up->close();
        } else $err = "Password lama tidak sesuai.";
        $check->close();
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ubah Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-dark text-light">
<main class="container py-5" style="max-width:560px"><h1>Ubah Password</h1>
<?php if($msg): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<?php if($err): ?><div class="alert alert-danger"><?=htmlspecialchars($err)?></div><?php endif; ?>
<form method="post" class="card card-body bg-secondary"><label class="form-label">Password lama</label><input class="form-control mb-3" type="password" name="password_lama" required>
<label class="form-label">Password baru</label><input class="form-control mb-3" type="password" name="password_baru" required minlength="6">
<label class="form-label">Konfirmasi password baru</label><input class="form-control mb-3" type="password" name="konfirmasi" required minlength="6">
<button class="btn btn-light">Simpan Password</button><a class="mt-3 link-light" href="dashboard.php">Kembali</a></form></main></body></html>