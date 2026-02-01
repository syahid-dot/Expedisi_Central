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
  <img src="wm.jpeg" alt="" style="width:47px; height:40px; position: fixed; padding-top:0.2cm; padding-left:5cm;"></img>
    <article align="center" style="font-size:14px;">BUKU PENGGANTI CENTRAL JAYA TRANSPORT</article>
<p align="center"><?php echo" Dari $dari Sampai $sampai"; ?></p>
<table>
	<thead>
		<tr>
		<th>
			<h6>No</h6>
		</th>
		<th>
			<h6>Tanggal</h6>
		</th>
		<th>
			<h6>Banyak</h6>
		</th>
		<th>
			<h6>Keterangan</h6>
		</th>
		<th>
			<h6>Biaya</h6>
		</th>                                                                             
		</tr>
	</thead>
	<tbody>
	<?php
	$no = 1; $biaya=0;
	$sql ="SELECT id_pengeluaran, tanggal, jumlah, nama, biayatunai FROM tbl_pengeluaran WHERE id_pengganti=1 AND tanggal BETWEEN '$_GET[dari]' AND '$_GET[sampai]' ORDER BY tanggal DESC LIMIT 0,500";
	$ret = $db->query($sql);                  
	while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
	$tmp = explode("-",$row['tanggal']);
	$tgl = $tmp[2]."-".$tmp[1]."-".$tmp[0];
	$biaya = $biaya + $row['biayatunai'];
	?>
		<tr>
		<td>
			<?php echo"$no"; ?>
		</td>
		<td>
			<?php echo"$tgl"; ?>
		</td>                      
		<td>
			<?php echo"$row[jumlah]"; ?>
		</td>
		<td>
			<?php echo"$row[nama]"; ?>
		</td>                       
		<td>
			<?php echo "Rp " . number_format($row['biayatunai'], 0, ",", "."); ?>
		</td>                      
		</tr> 
	<?php
	$no++;
	}                
	?>
		<tr>
		<td colspan="3"></td>
		<td></td>
		<td><?php echo "Rp " . number_format($biaya,0,',','.'); ?></td>
		</tr>                      
	</tbody>
	</table>
</br></br>
	<table style="width:100%">
	<tr>
		<td style="width:30%;" align="center" rowspan="2">
			</br></br></br></br>______</br><b>KASIR</b>
		</td>
		<td style="width:35%; border-right: 1px solid white" align="center" rowspan="2">
			</br></br></br></br>____________</br>
			<b>PEMBUKUAN</b>
		</td>
		<td style="width:35%;" align="center" rowspan="2">
			</br></br></br></br>____________</br>
			<b>DISETUJUI</b>
		</td>
	</tr>
	<tr>
			
	</tr>
</table>	
</Body>
</html>