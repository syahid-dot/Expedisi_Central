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
    $sql ="SELECT * FROM tbl_suratjalan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
    $row = $db->query($sql);                  
    $cek = $row->fetchArray(SQLITE3_ASSOC);
    if($cek['id_sj']!=""){
?>
    <a href="laporanarmadacetak.php?<?php echo"dari=$_POST[dari]&sampai=$_POST[sampai]"; ?>" target="_blank" class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
    <h4 align="center">REKAP JUMLAH MUATAN TRUCK</h4>
    <p align="center"><?php echo"Dari $dari Sampai $sampai"; ?></p>
    <table class="table table-bordered">
        <thead class="text-dark fs-4">
            <tr>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">No</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Nopol</h6>
            </th>
            <?php
            $x=0; $data = [];                   
            $mitra ="SELECT mitra FROM tbl_mitra";
            $mt = $db->query($mitra);                  
            while($mtr = $mt->fetchArray(SQLITE3_ASSOC) ) {
            $data[$x] = $mtr['mitra'];
            ?>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0"><?php echo"$mtr[mitra]"; ?></h6>
            </th>
            <?php
            $x++;
            }
            ?>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Jumlah</h6>
            </th>            
            </tr>
        </thead>
        <tbody>
        <?php        
        $no = 1;
        $sql ="SELECT DISTINCT nopol, COUNT (nopol) AS np FROM tbl_suratjalan WHERE masa_berlaku BETWEEN '$_POST[dari]' AND '$_POST[sampai]' GROUP BY nopol";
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
            <?php
            $y=0;
            for($y=0; $y<count($data); $y++){
            $sql1 ="SELECT COUNT(jenismuatan) AS jn FROM tbl_suratjalan WHERE masa_berlaku BETWEEN '$_POST[dari]' AND '$_POST[sampai]' AND nopol='$row[nopol]' and jenismuatan='$data[$y]' GROUP BY nopol";
            $ret1 = $db->query($sql1);
            $rows = $ret1->fetchArray(SQLITE3_ASSOC);
            if($rows['jn']!=""){
            ?>
            <td class="border-bottom-0">
                <p class="mb-0 fw-normal"><?php echo"$rows[jn]"; ?></p>
            </td>
            <?php
            }else{
            ?>
            <td class="border-bottom-0">
                <p class="mb-0 fw-normal">0</p>
            </td>
            <?php
            }
            
            }
            ?>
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