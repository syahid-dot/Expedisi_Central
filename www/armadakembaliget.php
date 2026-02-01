<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
require_once('koneksi.php');

$sql ="SELECT * FROM tbl_suratjalan WHERE id_sj='$_POST[shipment]'";
$ret = $db->query($sql);                  
$row = $ret->fetchArray(SQLITE3_ASSOC);
echo"Tanggal : $row[masa_berlaku] | Supir : $row[supir] | Nopol : $row[nopol]";
?>