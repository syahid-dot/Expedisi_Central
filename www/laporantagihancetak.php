<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
header("Location: index.php");
exit();
}
require_once('koneksi.php');
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Expedisi</title>  
  <!-- Normalize or reset CSS with your favorite library -->
  <style>
    table, td, th {
      border: 1px solid;
      word-wrap: break-word;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size:15px;
      margin:1px;
      table-layout: fixed;       
    }
	@media print
	{
    table, td, th {
      border: 1px solid;
      word-wrap: break-word;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      page-break-after: always;
      font-size:15px;
	  padding-left:0.5px;
      table-layout: fixed;
    }
    @page { size: landscape; margin:2px;}
	}
  </style>
</head>
<body onload="window.print()">

<section style="margin:1px; padding:0px; width: 330mm; height: 210mm; font-family:arial;">
  <img src="wm.jpeg" alt="" style="width:47px; height:40px; position: fixed; padding-top:0cm; padding-left:0.5cm;"></img>
  <?php
$sql ="SELECT kode, jenismuatan FROM tbl_suratjalan AS s JOIN tbl_tagihan AS t ON s.id_sj=t.idsj WHERE kode='$_GET[id]' ORDER BY id_sj ASC";
$data = $db->query($sql);                  
$rows = $data->fetchArray(SQLITE3_ASSOC);
echo "<p style='padding-left:2cm;'>Nama Perusahaan : $rows[jenismuatan]<br> No. Tagihan : $rows[kode]</p>";
$sql ="SELECT ket FROM tbl_mitra WHERE mitra='$rows[jenismuatan]'";
$data = $db->query($sql);                  
$cek = $data->fetchArray(SQLITE3_ASSOC);
?>                            
<hr>
<table>
<thead>
    <tr>
    <th>
        <h6>No</h6>
    </th>                        
    <th>
        <h6>Nopol</h6>
    </th>
    <th>
        <h6>Tanggal Kirim</h6>
    </th>
    <th>
        <h6>NO. Rekap(shipment)</h6>
    </th>
    <?php
    if($cek['ket']==1){
    ?>
    <th>
        <h6>Berat</h6>
    </th>
    <?php
    }
    ?>
    <th>
        <h6>Keterangan</h6>
    </th>
    </tr>
</thead>
<tbody>
<?php
$no = 1; $berat = 0;
$sql ="SELECT id_sj, nopol, shipment, berat, tgl_kirim, rutepulang, idtagihan FROM tbl_suratjalan AS s JOIN tbl_tagihan AS t ON s.id_sj=t.idsj WHERE t.kode='$_GET[id]' ORDER BY id_sj ASC";
$ret = $db->query($sql);                  
while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
$kirim = explode("-",$row['tgl_kirim']);
$tglkirim = $kirim[2]."-".$kirim[1]."-".$kirim[0];
?>
    <tr>
    <td>
        <?php echo"$no"; ?>
    </td>
    <td">
        <?php echo"$row[nopol]"; ?>
    </td>
    <td>
        <?php echo"$tglkirim"; ?>
    </td>
    <td>        
        <?php echo"$row[shipment]"; ?>
    </td>
    <?php
    $berat = $berat + $row['berat'];
    if($cek['ket']==1){
    ?>
    <td>
        <?php echo number_format($row['berat'], 0, ",", "."); ?>        
    </td>
    <?php
    }
    ?>
    <td>   
        <?php echo"$row[rutepulang]"; ?>
    </td>
    </tr> 
<?php
$no++;
}                
?>
<?php
    if($cek['ket']==1){
?>
    <tr>
    <td colspan="<?php if($cek['ket']==1){ echo "4"; } ?>"></td>                                  
    <td>        
        <?php echo number_format($berat, 0, ",", "."); ?>
    </td>                                          
    <td></td>
    </tr>
<?php
    }
?>
</tbody>
</table>
</section>
</Body>
</html>