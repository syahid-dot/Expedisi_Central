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
      font-size:15px;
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
      page-break-after: always;
      font-size:15px;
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
    <article align="center" style="font-size:14px;">BUKU EXPEDISI CENTRAL JAYA TRANSPORT</article>
    <p align="center"><?php echo"Dari $dari Sampai $sampai"; ?></p>
<table>
<thead>
    <tr>	
        <th rowspan="2" width="2%">
            <h5>No</h5>
        </th>                        
        <th rowspan="2" width="13%">
            <h5>Nopol & Supir</h5>
        </th>
        <th colspan="4">
            <h5>BERANGKAT</h5>
        </th>
        <th colspan="3">
            <h5>By PERJALANAN</h5>
        </th>
        <th colspan="3">
            <h5>PULANG</h5>
        </th>
        <th width="5%">
            <h5>LAIN - LAIN</h5>
        </th>                
    </tr>
    <tr>
        <th width="7%">
            <h5>Tanggal</h5>
        </th>
        <th width="5%">
            <h5>NO. SP</h5>
        </th>
        <th width="10%">
            <h5>Route Muatan</h5>
        </th>                      
        <th width="8%">
            <h5>JUMLAH</h5>
        </th>
        <th width="7%">
            <h5>Tanggal Pulang</h5>
        </th>
        <th width="10%">
            <h5>No.Rekap / Tanggal Kirim</h5>
        </th>
        <th width="10%">
            <h5>Route Muatan</h5>
        </th>                      
        <th width="8%">
            <h5>JUMLAH</h5>
        </th>
        <th width="8%">
            <h5>BERAT</h5>
        </th>
        <th width="6%">
            <h5>TANDA TERIMA</h5>
        </th>
        <th width="6%">
            <h5>PARAF</h5>
        </th>
    </tr>    
</thead>
<tbody>
<?php
$no = 1;
$sql ="SELECT id_sj, no_sj, tanggal, kode_order, status_armada, nopol, supir, rutetujuan, uang_berangkat, tgl_pulang, shipment, tgl_kirim, berat, rutepulang, uang_pulang FROM tbl_suratjalan WHERE masa_berlaku BETWEEN '$_GET[dari]' AND '$_GET[sampai]' ORDER BY tgl_kirim DESC LIMIT 0,150";
$ret = $db->query($sql);                  
while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
$tmp = explode("-",$row['tanggal']);
$tgl = $tmp[2]."-".$tmp[1]."-".$tmp[0];
@$pulang = explode("-",$row['tgl_pulang']);
@$tglpulang = $pulang[2]."-".$pulang[1]."-".$pulang[0];
@$kirim = explode("-",$row['tgl_kirim']);
@$tglkirim = $kirim[2]."-".$kirim[1]."-".$kirim[0];

$sqltt ="SELECT id_tt, kode FROM tbl_tandaterima WHERE id_sj='$row[id_sj]'";
$rettt = $db->query($sqltt);
$rowtt = $rettt->fetchArray(SQLITE3_ASSOC);
?>
    <tr <?php if(($row['shipment']=="Batal") OR ($row['shipment']=="batal") OR ($row['shipment']=="BATAL")){ echo"style='background-color:pink; font-weight:bold;'"; } ?>>    
        <td>
            <?php echo"$no"; ?>
        </td>
        <td>
            <?php echo"$row[nopol] & $row[supir]"; ?>
        </td>
        <td>
            <?php echo"$tgl"; ?>
        </td>
        <td>
            <?php echo"$row[status_armada].$row[no_sj]"; ?>
        </td>       
        <td>
            <?php echo"$row[rutetujuan]"; ?>
        </td>                  
        <td>
            <?php echo "Rp " . number_format($row['uang_berangkat'],0,',','.'); ?>
        </td>
        <td>
            <?php echo"$tglpulang"; ?>
        </td>
        <td>
            <?php echo"$row[shipment] / $tglkirim"; ?>
        </td>
        <td>
            <?php echo"$row[rutepulang]"; ?>
        </td>           
        <td>
            <?php echo "Rp " . number_format($row['uang_pulang'],0,',','.'); ?>
        </td>
        <td>
            <?php echo "$row[berat] KG"; ?>
        </td>
        <td style="text-align:center;">
            <?php if($rowtt['id_tt']!=""){ echo"A.$rowtt[kode]"; } ?>                                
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
</section>
</Body>
</html>