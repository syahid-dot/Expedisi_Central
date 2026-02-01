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
    <a href="laporanindukcontrolcetak.php?<?php echo"dari=$_POST[dari]&sampai=$_POST[sampai]&nopol=$_POST[nopol]"; ?>" target="_blank" class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
<h4 align="center">REKAP LAPORAN INDUK KONTROL</h4>
<p align="center"><?php echo" Nopol : $_POST[nopol] Dari $dari Sampai $sampai"; ?></p>
<table class="table table-bordered">
    <thead class="text-dark fs-4">
        <tr>
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">No</h6>
        </th>
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">TANGGAL</h6>
        </th>
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">S.P</h6>
        </th>
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">TANGGAL KIRIM</h6>
        </th>
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">SHIPMENT</h6>
        </th>                      
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">BIAYA PERJALANAN</h6>
        </th>
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">BIAYA BM</h6>
        </th>
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">ONGKOS</h6>
        </th>
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">NO REKAP INDUK</h6>
        </th>
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">KETERANGAN</h6>
        </th>
        <th class="border-bottom-0" rowspan="2">
            <h6 class="fw-semibold mb-0">TONASE</h6>
        </th>
        <th class="border-bottom-0" colspan="2">
            <h6 class="fw-semibold mb-0">PARAF</h6>
        </th>
        </tr>
        <tr>                                            
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">DIREKSI</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">KONTROL</h6>
        </th>
        </tr>                      
    </thead>
    <tbody>
    <?php
    $bln = date("m"); $thn = date("Y");
    $jumlah = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
    if($jumlah<10){
    $jumlah = "0".$jumlah;
    } 				  
    $no = 1; $berat=0; $datang=0; $pulang=0; $ongkos=0;
    $sql ="SELECT id_sj, no_sj, status_armada, masa_berlaku, uang_berangkat, isimuatan, shipment, berat, tgl_kirim, uang_pulang, ongkos FROM tbl_suratjalan WHERE masa_berlaku BETWEEN '$_POST[dari]' AND '$_POST[sampai]' AND nopol='$_POST[nopol]' AND tgl_kirim!=''";
    $ret = $db->query($sql);                  
    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
    $berat = $berat + $row['berat'];
    $datang = $datang + $row['uang_berangkat'];
    $pulang = $pulang + $row['uang_pulang'];
    $ongkos = $ongkos + $row['ongkos'];
    $tmp = explode("-",$row['masa_berlaku']);
    $masa = $tmp[2]."-".$tmp[1]."-".$tmp[0];
    $tmp = explode("-",$row['tgl_kirim']);
    $kirim = $tmp[2]."-".$tmp[1]."-".$tmp[0];

    $sqlt ="SELECT kode FROM tbl_tandaterima WHERE id_sj='$row[id_sj]'";
    $rett = $db->query($sqlt);                  
    $tt = $rett->fetchArray(SQLITE3_ASSOC);
    ?>
        <tr>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$masa"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[status_armada].$row[no_sj]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$kirim"; ?></p>
        </td>
        
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[shipment]"; ?></p>
        </td>                      
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['uang_berangkat'],0,',','.'); ?></p>
        </td>                      
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['uang_pulang'],0,',','.'); ?></p>
        </td>                      
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['ongkos'],0,',','.'); ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php if($tt['kode']!=""){ echo "A.$tt[kode]"; } ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[isimuatan]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[berat] KG"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"></p>
        </td>                    
        </tr>
    <?php
    $no++;
    }
    ?>
    </tbody>
</table>
<table>
<tbody>
    <tr>
    <td>
        <p class="mb-0 fw-normal">REKAP BIAYA PERJALANAN</p>
    </td>
    <td> : </td>
    <td><?php echo "Rp " . number_format($datang,0,',','.'); ?></td>                    
    </tr>
    <tr>
    <td>
        <p class="mb-0 fw-normal">REKAP BIAYA BONGKAR MUAT</p>
    </td>
    <td> : </td>
    <td><?php echo "Rp " . number_format($pulang,0,',','.'); ?></td>
    </tr>
    <tr>
    <td>
        <p class="mb-0 fw-normal">REKAP ONGKOS</p>
    </td>
    <td> : </td>
    <td><?php echo "Rp " . number_format($ongkos,0,',','.'); ?></td>
    </tr>               
    <tr>
    <td>
        <p class="mb-0 fw-normal">REKAP PENERIMAAN LAIN-LAIN</p>
    </td>
    <td> : </td>
    <td></td>
    </tr>
    <tr>
    <td>
        <p class="mb-0 fw-normal">REKAP PENGELUARAN LAIN-LAIN</p>
    </td>
    <td> : </td>
    <td></td>
    </tr>   
</tbody>
</table>