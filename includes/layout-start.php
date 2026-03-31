<?php
if (!isset($page_title)) {
    $page_title = 'MTBU / BTSJ Update Job';
}
if (!isset($page_description)) {
    $page_description = 'Media untuk update pekerjaan harian tim service MTBU dan BTSJ';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($page_description) ?>">

    <title><?= htmlspecialchars($page_title) ?></title>

    <link rel="icon" type="image/png" sizes="32x32" href="assets/faviconut.png">

    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
    <meta property="og:image" content="assets/faviconut.png">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>
<body class="min-h-screen bg-[linear-gradient(135deg,#0f172a,#1e293b,#334155)] font-sans text-white">