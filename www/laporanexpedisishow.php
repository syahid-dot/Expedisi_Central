<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
require_once('koneksi.php');
$awal = explode("-",$_POST['dari']);
$dari = $awal[2]."-".$awal[1]."-".$awal[0];
$akhir = explode("-",$_POST['sampai']);
$sampai = $akhir[2]."-".$akhir[1]."-".$akhir[0];
    $sql ="SELECT id_sj FROM tbl_suratjalan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
    $row = $db->query($sql);                  
    $cek = $row->fetchArray(SQLITE3_ASSOC);
    if($cek['id_sj']!=""){
?>
    <a href="laporanexpedisicetak.php?<?php echo"dari=$_POST[dari]&sampai=$_POST[sampai]&nopol=$_POST[nopol]&kota=$_POST[kota]"; ?>" target="_blank" class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
<h4 align="center">REKAP LAPORAN RUTE MUATAN TRUCK</h4>
<p align="center"><?php echo" Nopol : $_POST[nopol] Rute : $_POST[kota] Dari $dari Sampai $sampai"; ?></p>
<table class="table table-bordered">
    <thead class="text-dark fs-4">
        <tr>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">No</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Tanggal</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Nopol</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Supir</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Muatan</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Berat(KG)</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Tujuan</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Ongkos I</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Ongkos II</h6>
        </th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1; $berat=0; $datang=0; $pulang=0;
    $sql ="SELECT tanggal, nopol, supir, isimuatan, berat, uang_berangkat, rutepulang, uang_pulang FROM tbl_suratjalan WHERE nopol='$_POST[nopol]' AND rutetujuan='$_POST[kota]' AND masa_berlaku BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
    $ret = $db->query($sql);                  
    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
    $tmp = explode("-",$row['tanggal']);
    $tgl = $tmp[2]."-".$tmp[1]."-".$tmp[0];
    $berat = $berat + $row['berat'];
    $datang = $datang + $row['uang_berangkat'];
    $pulang = $pulang + $row['uang_pulang'];
    ?>
        <tr>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$tgl"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[nopol]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[supir]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[isimuatan]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[berat] KG"; ?></p>
        </td>     
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[rutepulang]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['uang_berangkat'],0,',','.'); ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['uang_pulang'],0,',','.'); ?></p>
        </td>
        </tr>
    <?php
    $no++;
    }
    ?>
        <tr>
        <td colspan="5"></td>
        <td><?php echo"$berat KG"; ?></td>
        <td></td>
        <td><?php echo "Rp " . number_format($datang,0,',','.'); ?></td>
        <td><?php echo "Rp " . number_format($pulang,0,',','.'); ?></td>
        </tr>
    </tbody>
</table>