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
    table {
      width: 100%;      
      border-collapse: collapse;
      page-break-after: always;
	  padding-left:0.5px;
    }
    table, td, th {
      border: 1px solid;
      word-wrap: break-word;
    }

	@media print
	{
    table {
      width: 100%;
      border-collapse: collapse;      
	  padding-left:0.5px;
    }
    table, td, th {
      border: 1px solid;
      word-wrap: break-word;
    }    
    @page { size: landscape; margin:2px;}
	}
  </style>
</head>
<body onload="window.print()">

<section style="margin:1px; padding:0px; width: 330mm; height: 210mm; font-family:arial;">
<!--<img src="wm.jpeg" alt="" style="width:500px; height:400px; z-index:-1; position: fixed; opacity: 0.1; padding-top:3cm; padding-left:8cm;">-->
<img src="wm.jpeg" alt="" style="width:55px; height:45px; position: fixed; padding-top:0.1cm; padding-left:11cm;"></img>
    <article align="center" style="font-size:14px;">LAPORAN INDUK KONTROL</article>
    <p align="center"><?php echo"Dari $dari Sampai $sampai"; ?></p>
<table>
    <thead style="font-size:12px;">
        <tr>
        <th rowspan="2" width="2%">
            No
        </th>
        <th rowspan="2" width="7%">
            TANGGAL
        </th>
        <th rowspan="2" width="5%">
            S.P
        </th>
        <th rowspan="2" width="7%">
            TANGGAL KIRIM
        </th>
        <th rowspan="2" width="12%">
            SHIPMENT
        </th>                      
        <th rowspan="2" width="8%">
            BIAYA PERJALANAN
        </th>
        <th rowspan="2" width="7%">
            BIAYA BM
        </th>
        <th rowspan="2" width="9%">
            ONGKOS
        </th>
        <th rowspan="2" width="7%">
            NO REKAP INDUK
        </th>
        <th rowspan="2" width="7%">
            KETERANGAN
        </th>
        <th rowspan="2" width="7%">
            TONASE
        </th>
        <th colspan="2" width="14%">
            PARAF
        </th>
        </tr>
        <tr>                                            
        <th>
            DIREKSI
        </th>
        <th>
            KONTROL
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
    $sql ="SELECT id_sj, no_sj, status_armada, masa_berlaku, uang_berangkat, isimuatan, shipment, berat, tgl_kirim, uang_pulang, ongkos FROM tbl_suratjalan WHERE masa_berlaku BETWEEN '$_GET[dari]' AND '$_GET[sampai]' AND nopol='$_GET[nopol]' AND tgl_kirim!=''";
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
        <td>
            <?php echo"$no"; ?>
        </td>
        <td>
            <?php echo"$masa"; ?>
        </td>
        <td>
            <?php echo"$row[status_armada].$row[no_sj]"; ?>
        </td>
        <td>
            <?php echo"$kirim"; ?>
        </td>        
        <td>
            <?php echo"$row[shipment]"; ?>
        </td>                      
        <td>
            <?php echo "Rp " . number_format($row['uang_berangkat'],0,',','.'); ?>
        </td>                      
        <td>
            <?php echo "Rp " . number_format($row['uang_pulang'],0,',','.'); ?>
        </td>                      
        <td>
            <?php echo "Rp " . number_format($row['ongkos'],0,',','.'); ?>
        </td>
        <td>
            <?php if($tt['kode']!=""){ echo "A.$tt[kode]"; } ?>
        </td>
        <td>
            <?php echo"$row[isimuatan]"; ?>
        </td>
        <td>
            <?php echo"$row[berat] KG"; ?>
        </td>
        <td>
            
        </td>
        <td>
            
        </td>                    
        </tr>
    <?php
    $no++;
    }
    ?>
    </tbody>
</table>
<br><br>
<table style="width:40%;">
<tbody>
    <tr>
    <td style="border:1px solid white">
        REKAP BIAYA PERJALANAN
    </td>
    <td style="border:1px solid white"> : </td>
    <td style="border:1px solid white"><?php echo "Rp " . number_format($datang,0,',','.'); ?></td>                    
    </tr>
    <tr>
    <td style="border:1px solid white">
        REKAP BIAYA BONGKAR MUAT
    </td>
    <td style="border:1px solid white"> : </td>
    <td style="border:1px solid white"><?php echo "Rp " . number_format($pulang,0,',','.'); ?></td>
    </tr>
    <tr>
    <td style="border:1px solid white">
        REKAP ONGKOS
    </td>
    <td style="border:1px solid white"> : </td>
    <td style="border:1px solid white"><?php echo "Rp " . number_format($ongkos,0,',','.'); ?></td>
    </tr>               
    <tr>
    <td style="border:1px solid white">
        REKAP PENERIMAAN LAIN-LAIN
    </td>
    <td style="border:1px solid white"> : </td>
    <td style="border:1px solid white"></td>
    </tr>
    <tr>
    <td style="border:1px solid white">
        REKAP PENGELUARAN LAIN-LAIN
    </td>
    <td style="border:1px solid white"> : </td>
    <td style="border:1px solid white"></td>
    </tr>   
</tbody>
</table>
</section>
</body>
</html>