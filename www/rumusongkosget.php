<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
require_once('koneksi.php');

$sql ="SELECT tonase, nilai FROM tbl_ongkos AS o JOIN tbl_mitra AS m ON o.id_mitra=m.idmitra JOIN tbl_kotarute AS k ON k.idkota=o.id_rute WHERE mitra='$_POST[jenis]' AND namakota='$_POST[rute]'";
$ret = $db->query($sql);                  
$row = $ret->fetchArray(SQLITE3_ASSOC);
if($row['tonase']==0){
    echo number_format($row['nilai'], 0, ",", ".");
}else if($row['tonase']==1){
    $nilai=0;
    $nilai = $row['nilai'] * $_POST['berat'];
    echo number_format($nilai, 0, ",", ".");
}else{
    echo "0";
}
?>