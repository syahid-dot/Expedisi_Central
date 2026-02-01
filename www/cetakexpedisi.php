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
    <th class="border-bottom-0" rowspan="2">
        <h6 class="fw-semibold mb-0">No</h6>
    </th>                        
    <th class="border-bottom-0" rowspan="2">
        <h6 class="fw-semibold mb-0">Nopol & Supir</h6>
    </th>
    <th colspan="5">
        <h6 class="fw-semibold mb-0">BERANGKAT</h6>
    </th>
    <th colspan="3">
        <h6 class="fw-semibold mb-0">By PERJALANAN</h6>
    </th>
    <th colspan="3">
        <h6 class="fw-semibold mb-0">PULANG</h6>
    </th>
    <th colspan="3">
        <h6 class="fw-semibold mb-0">LAIN - LAIN</h6>
    </th>                
    </tr>
    <tr>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">Tanggal</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">NO. SP</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">NO. TT</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">Route Muatan</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">RIT / TRUCK</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">KB</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">NA</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">JUMLAH</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">Tanggal Pulang</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">No.Rekap / Tanggal Kirim</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">Route Muatan</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">KB</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">NA</h6>
    </th>
    <th class="border-bottom-0">
        <h6 class="fw-semibold mb-0">JUMLAH</h6>
    </th>
    </tr>
</thead>
<tbody>
<?php
$no = 1;
$sql ="SELECT * FROM tbl_suratjalan WHERE tanggal BETWEEN '$_GET[dari]' AND '$_GET[sampai]'";
$ret = $db->query($sql);                  
while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
?>
    <tr>
    <td class="border-bottom-0">
        <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
    </td>
    <td class="border-bottom-0">
        <p class="mb-0 fw-normal"><?php echo"$row[nopol] & $row[supir]"; ?></p>
    </td>
    <td class="border-bottom-0">
        <p class="mb-0 fw-normal"><?php echo"$row[tanggal]"; ?></p>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo"$row[no_sj]"; ?></p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo"$row[kode_order]"; ?></p>                            
        </div>
    </td>                
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo"$row[rutetujuan]"; ?></p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal">1</p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo"$row[no_sj]"; ?></p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo"$row[no_sj]"; ?></p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['uang_berangkat'],0,',','.'); ?></p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo"$row[tgl_pulang]"; ?></p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo"$row[no_rekap] / $row[tgl_kirim]"; ?></p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo"$row[rutepulang]"; ?></p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo"$row[no_sj]"; ?></p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo"$row[no_sj]"; ?></p>                            
        </div>
    </td>
    <td class="border-bottom-0">
        <div class="d-flex align-items-center gap-2">
        <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['uang_pulang'],0,',','.'); ?></p>                            
        </div>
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