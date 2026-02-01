<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
header("Location: index.php");
exit();
}
require_once('koneksi.php');
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modernize Free</title>
  <link rel="shortcut icon" type="image/png" href="assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="assets/css/styles.min.css" />
</head>

<body onload="window.print()">
<table class="table table-bordered">
    <thead class="text-dark fs-4">
        <tr>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">No</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Nopol</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Supir</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Jumlah</h6>
        </th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    $sql ="SELECT DISTINCT nopol, supir, COUNT (nopol) AS np FROM tbl_suratjalan WHERE tanggal BETWEEN '$_GET[dari]' AND '$_GET[sampai]' GROUP BY nopol, supir";
    $ret = $db->query($sql);                  
    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
    ?>
        <tr>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[nopol]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[supir]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[np]"; ?></p>
        </td>
        </tr>
    <?php
    $no++;
    }
    ?>
    </tbody>
</table>
</Body>
</html>