<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
require_once('koneksi.php');
if($_POST['pilihan']==1){
    $sql ="SELECT * FROM tbl_suratjalan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
    $row = $db->query($sql);                  
    $cek = $row->fetchArray(SQLITE3_ASSOC);
    if($cek['id_sj']!=""){
?>
    <a href="cetakexpedisi.php?<?php echo"dari=$_POST[dari]&sampai=$_POST[sampai]"; ?>" target="_blank" class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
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
    $sql ="SELECT * FROM tbl_suratjalan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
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
<?php
}else if($_POST['pilihan']==2){
    $sql ="SELECT * FROM tbl_suratjalan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
    $row = $db->query($sql);                  
    $cek = $row->fetchArray(SQLITE3_ASSOC);
    if($cek['id_sj']!=""){
?>
    <a href="cetakarmada.php?<?php echo"dari=$_POST[dari]&sampai=$_POST[sampai]"; ?>" target="_blank" class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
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
    $sql ="SELECT DISTINCT nopol, supir, COUNT (nopol) AS np FROM tbl_suratjalan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]' GROUP BY nopol, supir";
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
<?php
}else if($_POST['pilihan']==3){
    $sql ="SELECT * FROM tbl_suratjalan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
    $row = $db->query($sql);                  
    $cek = $row->fetchArray(SQLITE3_ASSOC);
    if($cek['id_sj']!=""){
?>
    <a href="#"class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
    <table class="table table-bordered">
    <thead class="text-dark fs-4">
        <tr>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">No</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Kode</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Nopol Truck</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Tanggal Kirim</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Jumlah Dok</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">No Rekap</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Berat(kg)</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Keterangan</h6>
        </th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1; $tot = 0;
    $sql ="SELECT nopol, tgl_kirim, no_rekap, berat FROM tbl_suratjalan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]' AND berat!=0 GROUP BY nopol, supir";
    $ret = $db->query($sql);                  
    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
    ?>
        <tr>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal">R / RK</p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[nopol]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[tgl_kirim]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal">3 Lembar</p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[no_rekap]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[berat] KG"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"></p>
        </td>
        </tr>
    <?php
        $tot = $tot + $row['berat'];
    $no++;
    }
    ?>
        <tr>
        <td class="border-bottom-0" colspan="6">
            <p class="mb-0 fw-normal"></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$tot"; ?> KG</p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"></p>
        </td>
        </tr>    
    </tbody>
    </table>
<?php
}else{
    $sql ="SELECT * FROM tbl_suratjalan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
    $row = $db->query($sql);                  
    $cek = $row->fetchArray(SQLITE3_ASSOC);
    if($cek['id_sj']!=""){
?>
    <a href="#"class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
    <table class="table table-bordered">
    <thead class="text-dark fs-4">
        <tr>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">No</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Kode</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Nopol Truck</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Tanggal Kirim</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Jumlah Dok</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">No Rekap</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Keterangan</h6>
        </th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1; $tot = 0;
    $sql ="SELECT nopol, tgl_kirim, no_rekap, berat FROM tbl_suratjalan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]' AND berat=0 GROUP BY nopol, supir";
    $ret = $db->query($sql);                  
    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
    ?>
        <tr>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal">R / RK</p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[nopol]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[tgl_kirim]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal">3 Lembar</p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[no_rekap]"; ?></p>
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
<?php
}
?>