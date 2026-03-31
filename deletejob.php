<?php
include 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die('ID tidak valid.');
}

$query = "DELETE FROM jobs WHERE id = $id";

if (mysqli_query($conn, $query)) {
    header('Location: listjob.php');
    exit;
} else {
    die('Gagal menghapus data: ' . mysqli_error($conn));
}