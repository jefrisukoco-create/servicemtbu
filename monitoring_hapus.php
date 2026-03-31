<?php
include 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    mysqli_query($conn, "DELETE FROM job_monitoring WHERE id = $id") or die('Gagal hapus: ' . mysqli_error($conn));
}

header('Location: monitoring.php');
exit;