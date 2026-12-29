<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit;
}

$keyword = trim($_POST["keyword"] ?? "");

// Deteksi kolom agar endpoint tetap bekerja pada variasi struktur tabel article.
$columns = [];
$columnResult = $conn->query("SHOW COLUMNS FROM article");
if (!$columnResult) {
    http_response_code(500);
    echo '<tr><td colspan="5" class="text-center text-danger">Tabel article tidak ditemukan atau struktur database belum sesuai.</td></tr>';
    exit;
}
while ($column = $columnResult->fetch_assoc()) {
    $columns[] = $column["Field"];
}
$columnResult->free();

$required = ["id", "judul", "tanggal"];
foreach ($required as $field) {
    if (!in_array($field, $columns, true)) {
        http_response_code(500);
        echo '<tr><td colspan="5" class="text-center text-danger">Kolom wajib ' . htmlspecialchars($field, ENT_QUOTES, "UTF-8") . ' tidak ditemukan pada tabel article.</td></tr>';
        exit;
    }
}

$searchable = [];
foreach (["judul", "isi", "tanggal", "username"] as $field) {
    if (in_array($field, $columns, true)) $searchable[] = $field;
}
if (!$searchable) $searchable = ["judul"];

$where = implode(" OR ", array_map(fn($field) => "`$field` LIKE ?", $searchable));
$sql = "SELECT * FROM article WHERE $where ORDER BY `tanggal` DESC";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    http_response_code(500);
    echo '<tr><td colspan="5" class="text-center text-danger">Query artikel gagal: ' .
         htmlspecialchars($conn->error, ENT_QUOTES, "UTF-8") . '</td></tr>';
    exit;
}
$search = "%" . $keyword . "%";
$types = str_repeat("s", count($searchable));
$params = array_fill(0, count($searchable), $search);
$stmt->bind_param($types, ...$params);

if (!$stmt->execute()) {
    http_response_code(500);
    echo '<tr><td colspan="5" class="text-center text-danger">Gagal menjalankan pencarian artikel.</td></tr>';
    $stmt->close();
    exit;
}
$result = $stmt->get_result();

function esc_article($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
function highlight_article($value, $keyword) {
    $safe = esc_article($value);
    if ($keyword === "") return $safe;
    $needle = esc_article($keyword);
    return str_ireplace($needle, '<span class="bg-danger-subtle text-dark rounded px-1">' . $needle . '</span>', $safe);
}

$no = 1;
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = (int)$row["id"];
        $judul = highlight_article($row["judul"] ?? "", $keyword);
        $tanggal = highlight_article($row["tanggal"] ?? "", $keyword);
        $username = isset($row["username"]) ? highlight_article($row["username"], $keyword) : "";
        $gambar = !empty($row["gambar"]) ? basename($row["gambar"]) : "";

        echo '<tr><td>' . $no++ . '</td><td>';
        if ($gambar !== "" && is_file(__DIR__ . "/img/" . $gambar)) {
            echo '<img src="img/' . esc_article($gambar) . '" width="70" height="55" style="object-fit:cover" alt="Foto artikel">';
        } else echo '-';
        echo '</td><td><strong>' . $judul . '</strong>';
        if ($username !== "") echo '<br><small class="text-secondary">oleh: ' . $username . '</small>';
        echo '</td><td>' . $tanggal . '</td><td class="text-nowrap">';
        echo '<a class="btn btn-sm btn-outline-info" href="article.php?edit=' . $id . '">Edit</a> ';
        echo '<form method="post" class="d-inline" onsubmit="return confirm(\'Hapus artikel ini?\')">';
        echo '<input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="' . $id . '">';
        echo '<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></td></tr>';
    }
} else {
    echo '<tr><td colspan="5" class="text-center text-secondary">Artikel tidak ditemukan.</td></tr>';
}
$stmt->close();
?>