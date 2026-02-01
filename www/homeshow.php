<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
require_once('koneksi.php');
    $sql ="SELECT * FROM tbl_saldo WHERE tanggal='$_POST[tanggal]'";
    $row = $db->query($sql);                  
    $cek = $row->fetchArray(SQLITE3_ASSOC);
    if($cek['id_saldo']!=""){
?>
    <a href="homecetak.php?<?php echo"tanggal=$_POST[tanggal]"; ?>" target="_blank" class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
<?php
setlocale(LC_ALL, 'id_ID');
$date= $_POST['tanggal'];
$tmp = explode("-",$date);
$tmp = $tmp[2]."-".$tmp[1]."-".$tmp[0];
$hari = date('l', strtotime($date));
$daftar_hari = array(
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
    );
	$sql ="SELECT SUM(pemasukantunai) AS tunai, SUM(pemasukansangu) AS sangu, SUM(pengeluarantunai) AS klrtunai, SUM(pengeluaransangu) AS klrsangu, kode FROM tbl_saldo WHERE tanggal='$date' ORDER BY id_saldo DESC LIMIT 0,1";
	$ret = $db->query($sql);                  
	$kas = $ret->fetchArray(SQLITE3_ASSOC);
	$saldo=0; 
	$msk =  $kas['tunai'] + $kas['sangu'];
	$klr =  $kas['klrtunai'] + $kas['klrsangu'];
	$saldo = $msk - $klr;                   
?>
<div class="mb-3 row">
    <div class="col-sm-4">
    <?php
    echo "Hari : "; echo $daftar_hari[$hari]; echo"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tanggal : $tmp";
    ?>
    </div>
    <div class="col-sm-4" align="center">
    <b>BUKU KAS</b>
    </div>
    <div class="col-sm-4">
    <?php
    echo "No : $kas[kode] &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Saldo : "; echo "Rp " . number_format($saldo, 0, ",", ".");
    ?>
    </div>
    <div class="col-sm-6">
    <table class="table table-collapse">
    <thead class="text-dark fs-4">
        <tr>
        <th class="border-bottom-0" colspan="4">
            <h6 class="fw-semibold mb-0">PEMASUKAN</h6>
        </th>
        <tr>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">No</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Keterangan</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Ref</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Jumlah</h6>
        </th>                                    
        </tr>                      
    </thead>
    <tbody>
    <?php
    $no = 1; $total = 0; $nominal = 0;
    $tgl = $_POST['tanggal'];
    $sql ="SELECT m.kode, m.keterangan, m.tunai, m.sangu FROM tbl_kasmasuk AS m JOIN tbl_saldo AS s ON m.id_saldo=s.id_saldo WHERE s.tanggal='$tgl' ORDER BY id_kasmasuk DESC";
    $ret = $db->query($sql);                  
    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
    $nominal = $row['sangu'] + $row['tunai'];
    $total = $total + $nominal;
    ?>
        <tr>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
        </td>
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo"$row[keterangan]"; ?></p>                            
            </div>
        </td>          
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[kode]"; ?></p>
        </td>                                                                
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($nominal, 0, ",", "."); ?></p>                            
            </div>
        </td>                        
        </tr>
    <?php
    $no++;
    }                                        
    ?>
        <tr>
        <td colspan="3">
        </td>                       
        <td>
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($total, 0, ",", "."); ?></p>
        </td>
        </tr>                    
    </tbody>                     
    </table>                    
    </div>
    <div class="col-sm-6">
    <table class="table table-collapse">
    <thead class="text-dark fs-4">
        <tr>
        <th class="border-bottom-0" colspan="4">
            <h6 class="fw-semibold mb-0">PENGELUARAN</h6>
        </th>                                  
        </tr>
        <tr>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">No</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Keterangan</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Ref</h6>
        </th>
        <th class="border-bottom-0">
            <h6 class="fw-semibold mb-0">Jumlah</h6>
        </th>                                    
        </tr>                      
    </thead>
    <tbody>
    <?php
    $no = 1; $total = 0; $nominal = 0;
    $sql ="SELECT p.kode, p.nama, p.biayatunai, p.biayasangu FROM tbl_pengeluaran AS p JOIN tbl_saldo AS s ON p.id_saldo=s.id_saldo WHERE s.tanggal='$tgl' ORDER BY id_pengeluaran DESC";
    $ret = $db->query($sql);                  
    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
    $nominal = $row['biayasangu'] + $row['biayatunai'];
    $total = $total + $nominal;
    ?>
        <tr>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
        </td>
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo"$row[nama]"; ?></p>                            
            </div>
        </td>           
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[kode]"; ?></p>
        </td>                                                               
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($nominal, 0, ",", "."); ?></p>                            
            </div>
        </td>                        
        </tr>
    <?php
    $no++;
    }                                      
    ?>
        <tr>
        <td colspan="3">
        </td>                       
        <td>
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($total, 0, ",", "."); ?></p>
        </td>
        </tr>                    
    </tbody>                    
    </table>
    </div>
</div>