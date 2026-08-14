<?php
$buku = "Belajar PHP";
$halaman = "20 Halaman";
$penerbit = "PT. Gramedia";
$tahun = 2023;
$background = "#1D4533";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Tes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="card">
        <img src="https://elibrary.bsi.ac.id/assets/images/buku/230419.jpg" alt="">

    <?php

    echo "<h1>Detail Buku</h1>";
    ?>

    <div class="informasi">
            <p>Buku ini berjudul : <?php echo $buku; ?></p>
            <p>Buku memiliki : <?php echo $halaman; ?></p>
            <p>Buku ini diterbitkan oleh : <?php echo $penerbit; ?></p>
            <p>Buku ini diterbitkan pada : <?php echo $tahun; ?></p>
        </div>

</div>
</body>
</html>