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
  <title>Expedisi</title>
  <!-- Normalize or reset CSS with your favorite library -->
  <style>
    @page {
      size: portrait;
    }
	table, td, th {
      border: 1px solid;
	    border-collapse: collapse;
      text-align: center;
    }
	table {
      width: 95%;
	    height:5px;
      font-size:13px;
      margin:1px;
    }
    @media print
    {
	    table, td, th {
		  border: 1px solid;
      border-collapse: collapse;
		  text-align: center; 
		}
      @page { size: portrait; margin:2px;}
	  table {
		  width: 95%;
		  height:5px;
		  font-size:13px;
		  margin:2px;
		}
    }
  </style>
</head>
<body onload="window.print()">
<section style="margin:1px; padding:0px; width: 210mm; height: 330mm; font-family:arial;">
<img src="wm.jpeg" alt="" style="width:47px; height:40px; position: fixed; padding-top:0cm; padding-left:6cm;"></img>
<article align="center" style="font-size:14px; line-height: 1;">REKAP JUMLAH MUATAN TRUCK</article>    
<p align="center"style="font-size:14px; line-height: 1;"><?php echo"Dari $dari Sampai $sampai"; ?></p>
<table cellpadding="0" cellspacing="0">
  <thead>
      <tr>
      <th>
          <h5>No</h5>
      </th>
      <th>
          <h5>Nopol</h5>
      </th>
      <?php
      $x=0; $data = [];                   
      $mitra ="SELECT mitra FROM tbl_mitra";
      $mt = $db->query($mitra);                  
      while($mtr = $mt->fetchArray(SQLITE3_ASSOC) ) {
      $data[$x] = $mtr['mitra'];
      ?>
      <th>
          <h5><?php echo"$mtr[mitra]"; ?></h5>
      </th>
      <?php
      $x++;
      }
      ?>
      <th>
          <h5>Jumlah</h5>
      </th>      
      </tr>
  </thead>
  <tbody>
  <?php
  $bln = date("m"); $thn = date("Y");
  $jumlah = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
  $awal = $thn."-".$bln."-01";
  $akhir = $thn."-".$bln."-".$jumlah;
  $no = 1;
  $sql ="SELECT DISTINCT nopol, COUNT (nopol) AS np FROM tbl_suratjalan WHERE masa_berlaku BETWEEN '$_GET[dari]' AND '$_GET[sampai]' GROUP BY nopol";
  $ret = $db->query($sql);                  
  while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
  ?>
      <tr>
      <td>
          <?php echo"$no"; ?>
      </td>
      <td>
          <?php echo"$row[nopol]"; ?>
      </td>
      <?php
      $y=0;
      for($y=0; $y<count($data); $y++){
      $sql1 ="SELECT COUNT(jenismuatan) AS jn FROM tbl_suratjalan WHERE masa_berlaku BETWEEN '$_GET[dari]' AND '$_GET[sampai]' AND nopol='$row[nopol]' and jenismuatan='$data[$y]' GROUP BY nopol";
      $ret1 = $db->query($sql1);
      $rows = $ret1->fetchArray(SQLITE3_ASSOC);
      if($rows['jn']!=""){
      ?>
      <td>
          <?php echo"$rows[jn]"; ?>
      </td>
      <?php
        }else{
      ?>
      <td>
          0
      </td>
      <?php
        }
      
      }
      ?>
      <td>
          <?php echo"$row[np]"; ?>
      </td>                      
      </tr>
  <?php
  $no++;
  }
  ?>
  </tbody>
</table>
</section>
</Body>
</html>