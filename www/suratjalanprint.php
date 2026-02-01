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
$no = 1;
$sql ="SELECT * FROM tbl_suratjalan WHERE id_sj='$_GET[id]'";
$ret = $db->query($sql);                  
$row = $ret->fetchArray(SQLITE3_ASSOC);
$tmp = explode("-", $row['masa_berlaku']);
$tgl = $tmp[2]."-".$tmp[1]."-".$tmp[0];
$hariini = date("d-m-Y");
?>
<section style="padding:0px; height:10cm; margin-top:0.5px; width: 20cm; font-family:arial;">
<!--<img src="wm.jpeg" alt="" style="width:400px; height:350px; z-index:1; position: fixed; opacity: 0.1; padding-top:1cm; padding-left:3cm;"></img>-->

<div style="width:20cm; margin-top:0.5px;">
<img src="wm.jpeg" alt="" style="width:50px; height:45px; position: fixed; padding-top:0.5cm; padding-left:2.5cm;"></img>
  <div style="width:20cm; margin-top:0px; text-align: center; font-family:Arial;">    
    <span style="font-size: 1.4em;"><b>CENTRAL JAYA GROUP</b></span>	
  </div> 
  <img src="garis1.png" style="padding-left:6.7cm; padding-top:0cm; position: fixed;"></img><br>

  <div style="width:20cm; margin-top:0px; text-align: center; font-family:Arial;">
    <span style="font-size: 1.0em;"><b>SURAT PENGANTAR</b></span>
    <br>
    <span style="font-size: 1.0em;"><b> <?php echo"NO.SP.</b><b> $row[status_armada].$row[no_sj]"; ?></b></span>
  </div>
  <img src="garis.png" style="padding-left:7.8cm; padding-top:0cm; position: fixed;"></img>
<br>
  <span style=" padding-left:2.5cm; font-size: 1em; text-align: justify; font-family:Arial; line-height: 0.8;">Dengan Hormat,</span><br>
  <span style=" padding-left:3cm; font-size: 1em; text-align: justify; font-family:Arial; line-height: 0.8;">No Order : <?php echo"$row[kode_order]"; ?></span><br>
  <span style=" padding-left:3cm; font-size: 1em; text-align: justify; font-family:Arial; line-height: 0.8;">Pengorder : <?php echo"$row[pengorder]"; ?></span><br>
  <span style=" padding-left:2.5cm; font-size: 1em; text-align: justify; font-family:Arial; line-height: 0.8;">Mohon Truck No. Pol : <?php echo"$row[nopol]"; ?> Diijinkan isi Muatan.</span><br>
  <span style=" padding-left:2.5cm; font-size: 1em; text-align: justify; font-family:Arial; line-height: 0.8;"> Surat Pengantar ini berlaku sampai dengan Tanggal <?php echo"$tgl"; ?></span><br>
  <span style=" padding-left:2.5cm; font-size: 1em; text-align: justify; font-family:Arial; line-height: 0.8;"> Hanya untuk satu kali pakai/jalan.</span><br>
  <span style=" padding-left:2.5cm; font-size: 1em; text-align: justify; font-family:Arial; line-height: 0.8;"> Sekian</span><br>
  <span style=" padding-left:2.5cm; font-size: 1em; text-align: justify; font-family:Arial; line-height: 0.8;"> Terima Kasih</span>
  <p style="font-size: 1em; text-align: center; padding-left: 7cm; line-height: 1; font-family:Arial;"><?php echo"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pamekasan, $hariini<br>Hormat Kami"; ?></p><br><br>
</div>
</section>
</Body>
</html>