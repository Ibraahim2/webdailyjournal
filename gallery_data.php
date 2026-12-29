<?php
require_once "koneksi.php";
header("Content-Type: application/json; charset=utf-8");
$result = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
$data = [];
if ($result) { while ($row = $result->fetch_assoc()) $data[] = $row; }
echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>