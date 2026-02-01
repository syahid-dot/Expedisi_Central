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
  <img src="wm.jpeg" alt="" style="width:47px; height:40px; position: fixed; padding-top:0.1cm; padding-left:4cm;"></img>
    <article align="center" style="font-size:14px;">BUKU PERBAIKAN CENTRAL JAYA TRANSPORT</article>
<p align="center"><?php echo" Nopol : $_GET[nopol] Dari $dari Sampai $sampai"; ?></p>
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
			<h6>Nopol</h6>
		</th>
		<th>
			<h6>Banyak</h6>
		</th>
		<th>
			<h6>Jenis Perbaikan</h6>
		</th>
		<th>
			<h6>Biaya</h6>
		</th>                      
	</tr>
</thead>
<tbody>
<?php
$no = 1; $biaya=0; $banyak=0;
$sql ="SELECT id_pengganti, tanggal, nopol, nama, nominal FROM tbl_perbaikan WHERE nopol='$_GET[nopol]' AND tanggal BETWEEN '$_GET[dari]' AND '$_GET[sampai]' ORDER BY tanggal DESC";
$ret = $db->query($sql);                  
while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
$tmp = explode("-",$row['tanggal']);
$tgl = $tmp[2]."-".$tmp[1]."-".$tmp[0];
$biaya = $biaya + $row['nominal'];
if($row['id_pengganti']==0){
	$banyak = 0;
  }{
	$sqlp ="SELECT jumlah FROM tbl_pengeluaran WHERE id_pengeluaran='$row[id_pengganti]'";
	$retp = $db->query($sqlp);                  
	$rowp = $retp->fetchArray(SQLITE3_ASSOC);
	$banyak = $rowp['jumlah'];
  }
?>
	<tr>
		<td>
			<?php echo"$no"; ?>
		</td>
		<td>
			<?php echo"$tgl"; ?>
		</td>                      
		<td>			
			<?php echo"$row[nopol]"; ?>
		</td>
		<td>			
			<?php echo"$banyak"; ?>			
		</td>
		<td>			
			<?php echo"$row[nama]"; ?>			
		</td>                       
		<td>			
			<?php echo "Rp " . number_format($row['nominal'], 0, ",", "."); ?>			
		</td>                  
	</tr>
<?php
$no++;
}
?>
	<tr>
	  <td colspan="4"></td>
	  <td></td>
	  <td><?php echo "Rp " . number_format($biaya,0,',','.'); ?></td>
	</tr>
</tbody>
</table>
Keterangan : </br></br></br></br>
<table style="width:100%">
	<tr>
		<td rowspan="2" style="width:40%; vertical-align: top;">Catatan : </td>
		<td style="width:15%; vertical-align: top;">Diketahui</td>
		<td style="width:15%; vertical-align: top;">Diperiksa</td>
		<td style="width:15%; vertical-align: top;">Disetujui</td>
		<td style="width:15%; vertical-align: top;">Sopir</td>
	</tr>
	<tr>
		<td></br></br></br></br></br></br></td>
		<td></br></br></br></br></br></br></td>
		<td></br></br></br></br></br></br></td>
		<td></br></br></br></br></br></br></td>
	</tr>
</table>
</section>
</Body>
</html>