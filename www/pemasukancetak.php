<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
header("Location: index.php");
exit();
}
require_once('koneksi.php');
$awal = explode("-",$_GET['dari']);
$dari = $awal[2]."-".$awal[1]."-".$awal[0];
$akhir = explode("-",$_GET['sampai']);
$sampai = $akhir[2]."-".$akhir[1]."-".$akhir[0];
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modernize Free</title>
  <link rel="shortcut icon" type="image/png" href="assets/images/logos/favicon.png" />
  <style>
    @page {
      size: portrait;
    }
	table, td, th {
      border: 1px solid;
	    border-collapse: collapse;
    }
	table {
      width: 100%;
	    height:5px;
      font-size:13px;
      margin:1px;
    }
    @media print
    {
	    table, td, th {
		  border: 1px solid;
      border-collapse: collapse;
		}
      @page { size: portrait; margin:2px;}
	  table {
		  width: 100%;
		  height:5px;
		  font-size:13px;
		  margin:2px;
		}
    }
  </style>
</head>

<body onload="window.print()">
<section style="margin:1px; padding:0px; width: 210mm; height: 330mm; font-family:arial;">
<img src="wm.jpeg" alt="" style="width:47px; height:40px; position: fixed; padding-top:0cm; padding-left:6.3cm;"></img>
<article align="center" style="font-size:14px; line-height: 1;">REKAP PEMASUKAN</article>    
<p align="center" style="font-size:13px;"><?php echo"Dari $dari Sampai $sampai"; ?></p>
<table>
    <thead>
        <tr>
        <th width="5%">
            <h6>No</h6>
        </th>
        <th width="10%">
            <h6>Kode</h6>
        </th>
        <th width="10%">
            <h6>Tanggal</h6>
        </th>
        <th width="25%">
            <h6>Keterangan</h6>
        </th>
        <th width="15%">
          <h6>Kas Tunai</h6>
        </th>
        <th width="15%">
          <h6>Kas Sangu</h6>
        </th>
        <th width="20%">
          <h6>Total</h6>
        </th> 
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1; $total = 0; $tunai = 0; $sangu = 0;
    $sql ="SELECT * FROM tbl_kasmasuk WHERE tanggal BETWEEN '$_GET[dari]' AND '$_GET[sampai]' ORDER BY tanggal DESC LIMIT 0,500";
    $ret = $db->query($sql);                  
    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
    $tmp = explode("-",$row['tanggal']);
    $tgl = $tmp[2]."-".$tmp[1]."-".$tmp[0];
    $total = $row['tunai'] + $row['sangu'];
    $tunai = $tunai + $row['tunai'];
    $sangu = $sangu + $row['sangu'];
    ?>
        <tr>
        <td>
            <?php echo"$no"; ?>
        </td>
        <td>
            <?php echo"$row[kode]"; ?>
        </td>
        <td>
            <?php echo"$tgl"; ?>
        </td>                      
        <td>
            <?php echo"$row[keterangan]"; ?>
        </td>
        <td>
            <?php echo "Rp " . number_format($total, 0, ",", "."); ?>
        </td>                
        <td>
            <?php echo "Rp " . number_format($row['tunai'], 0, ",", "."); ?>
        </td>
        <td>
            <?php echo "Rp " . number_format($row['sangu'], 0, ",", "."); ?>
        </td>
        </tr>
    <?php
    $no++;
    }                
    $total = 0; $total = $tunai + $sangu;         
    ?>
      <tr>
        <td colspan="4">
        </td>
        <td>
          <?php echo "Rp " . number_format($tunai, 0, ",", "."); ?>
        </td>
        <td>
          <?php echo "Rp " . number_format($sangu, 0, ",", "."); ?>
        </td>
        <td>
          <?php echo "Rp " . number_format($total, 0, ",", "."); ?>
        </td>
      </tr>         
    </tbody>
</table>