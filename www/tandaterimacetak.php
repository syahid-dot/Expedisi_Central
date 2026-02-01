<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
    header("Location: index.php");
    exit();
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Expedisi - Pengareb</title>
  <link rel="shortcut icon" type="image/png" href="assets/images/logos/favicon.png" />
  <style type="text/css">
    @page {
      size: portrait; height:15cm;
    }
    @media print
    {
      @page { size: portrait; margin-top:0px; margin-bottom:0px; margin-left:1px; margin-right:1px; height:10cm;}
    }
  </style>
</head>

<body onload="window.print()">
<?php
require_once('koneksi.php');
$no = 1; $jumlah=0;
$sql ="SELECT no_sj, status_armada, nopol, supir, uang_berangkat, jenismuatan, tgl_kirim, rutepulang, uang_pulang, t.kode FROM tbl_suratjalan AS s JOIN tbl_tandaterima AS t ON s.id_sj=t.id_sj WHERE id_tt='$_GET[id]'";
$ret = $db->query($sql);                  
$row = $ret->fetchArray(SQLITE3_ASSOC);
$tmp = explode("-", $row['tgl_kirim']);
$tgl = $tmp[2]."-".$tmp[1]."-".$tmp[0];
$jumlah = $row['uang_berangkat'] + $row['uang_pulang'];
?>
<section style="padding:0px; height:10cm; margin-top:0.5px; width: 20cm; font-family:arial;">
<!--<img src="wm.jpeg" alt="" style="width:400px; height:350px; z-index:1; position: fixed; opacity: 0.1; padding-top:1cm; padding-left:3cm;"></img>-->
	
<div style="width:20cm; margin-top:0.7px;">
<img src="wm.jpeg" alt="" style="width:50px; height:45px; position: fixed; padding-top:0.5cm; padding-left:2.5cm;"></img>
<img src="wm.jpeg" alt="" style="width:50px; height:45px; position: fixed; padding-top:0.5cm; padding-left:16cm;"></img>
  <div style="width:20cm; margin-top:0px; padding-bottom:0px; text-align: center; font-family:Arial;">
    <span style="font-size: 1.4em;"><b>CENTRAL JAYA GROUP</b></span>
  </div>
  <img src="garis1.png" style="padding-left:6.7cm; padding-top:0cm; position: fixed;"></img><br>
  <div style="width:20cm; margin-top:0px; padding-bottom:0px; text-align: center; font-family:Arial;">
	<span style="font-size: 1em; line-height:1.5;"><b>TANDA TERIMA</b></span><br>
	<span style="font-size: 1em;"><b>A.<?php echo"$row[kode]"; ?></b></span>
  </div>
  <img src="garis2.png" style="padding-left:8.5cm; padding-top:0cm; position: fixed;"></img><br>
  <table style="padding-left:4cm; font-size: 1em; text-align: justify; font-family:Arial; line-height: 1;">
	<tr>
		<td>Tanggal</td>
		<td>:</td>
		<td><?php echo"$tgl"; ?></td>
	</tr>
	<tr>
		<td>Nama</td>
		<td>:</td>
		<td><?php echo"$row[supir]"; ?></td>
	</tr>
	<tr>
		<td>No. Pol</td>
		<td>:</td>
		<td><?php echo"$row[nopol]"; ?></td>
	</tr>
	<tr>
		<td>Jumlah</td>
		<td>:</td>
		<td><?php echo"$jumlah"; ?></td>
	</tr>
	<tr>
		<td>No. SP</td>
		<td>:</td>
		<td><?php echo"$row[status_armada] $row[no_sj]"; ?></td>
	</tr>
	<tr>
		<td>Rute</td>
		<td>:</td>
		<td><?php echo"$row[rutepulang] $row[jenismuatan]"; ?></td>
	</tr>
	</table>
	<br>
	<table style="padding-left:11cm; font-size: 1.2em; text-align: justify; font-family:Arial; line-height: 0.5;">
	<tr>
		<td colspan="2"></td>
		<td>Yang Menerima</td>
	</tr>
  </table>
</div>
</section>
</Body>
</html>