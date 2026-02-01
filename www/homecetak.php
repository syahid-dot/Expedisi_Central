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
  <title>Modernize Free</title>
  <link rel="stylesheet" href="assets/css/styles.min.css" />  
  <link rel="shortcut icon" type="image/png" href="assets/images/logos/favicon.png" />
  <style>
    body{
        color:black;
    }
    table, td, th {
      border: 1px solid black;
      word-wrap: break-word;
    }
    h6{
        color:black;
    }
    
	@media print
	{
    table, td, th {
      border: 1px solid black;
      word-wrap: break-word;
	  font-size:17px;
    }
    h6{
        color:black;
    }
    @page { size: landscape; margin:2px;}
	}
  </style>
</head>

<body onload="window.print()">
<section style="margin:1px; padding:0px; width: 330mm; height: 210mm; font-family:arial;">
<?php
setlocale(LC_ALL, 'id_ID');
$date= $_GET['tanggal'];
$tmp = explode("-",$date);
$tmp = $tmp[2]."-".$tmp[1]."-".$tmp[0];
$hari = date('l', strtotime($date));
$daftar_hari = array(
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
    );
    $sql ="SELECT kode, saldo FROM tbl_saldo WHERE tanggal='$date'";
    $ret = $db->query($sql);                  
    $kas = $ret->fetchArray(SQLITE3_ASSOC);                 
?>
<div class="mb-3 row">
    <div class="col-sm-4" style="font-size:14px;">
    <?php
    echo "&nbsp;&nbsp;&nbsp;&nbsp;Hari : "; echo $daftar_hari[$hari]; echo"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tanggal : $tmp";
    ?>
    </div>
    <div class="col-sm-4" align="center">
    <b>BUKU KAS</b>
    </div>
    <div class="col-sm-4" style="font-size:14px;">
    <?php
    echo "No : $kas[kode] &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Saldo : "; echo "Rp " . number_format($kas['saldo'], 0, ",", ".");
    ?>
    </div>
    <div class="col-sm-6">
    <table width="98%">
    <thead style="text-align:center">
        <tr>
		<th style="border-left: 1px solid white; border-top: 1px solid white; border-bottom: 1px solid white;" rowspan="2">
		</th>
        <th colspan="4">
            <h6>PEMASUKAN</h6>
        </th>
        <tr>
        <th width="5%">
            <h6>No</h6>
        </th>
        <th width="63%">
            <h6>Keterangan</h6>
        </th>
        <th width="10%">
            <h6>Ref</h6>
        </th>
        <th width="20%">
            <h6>Jumlah</h6>
        </th>                                    
        </tr>                      
    </thead>
    <tbody>
    <?php
    $no = 1; $total = 0; $nominal = 0;
    $tgl = $_GET['tanggal'];
    $sql ="SELECT m.kode, m.keterangan, m.tunai, m.sangu FROM tbl_kasmasuk AS m JOIN tbl_saldo AS s ON m.id_saldo=s.id_saldo WHERE s.tanggal='$tgl' ORDER BY id_kasmasuk DESC";
    $ret = $db->query($sql);                  
    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
    $nominal = $row['sangu'] + $row['tunai'];
    $total = $total + $nominal;
    ?>
        <tr>
		<td style="border-left: 1px solid white; border-bottom: 1px solid white;"></td>
        <td>
            <?php echo"$no"; ?>
        </td>
        <td>
            <?php echo"$row[keterangan]"; ?>
        </td>          
        <td>
            <?php echo"$row[kode]"; ?>
        </td>                                                                
        <td style="text-align:right">
            <?php echo number_format($nominal, 0, ",", "."); ?>
        </td>                        
        </tr>
    <?php
    $no++;
    }                                        
    ?>
        <tr>
		<td style="border-left: 1px solid white; border-bottom: 1px solid white;"></td>
        <td colspan="3">
        </td>                       
        <td style="text-align:right">
            <?php echo "Rp " . number_format($total, 0, ",", "."); ?>
        </td>
        </tr>                    
    </tbody>                     
    </table>                    
    </div>
    <div class="col-sm-6">
    <table width="98%">
    <thead style="text-align:center">
        <tr>
        <th colspan="4">
            <h6>PENGELUARAN</h6>
        </th>                                  
        </tr>
        <tr>
        <th width="5%">
            <h6>No</h6>
        </th>
        <th width="63%">
            <h6>Keterangan</h6>
        </th>
        <th width="10%">
            <h6>Ref</h6>
        </th>
        <th width="20%">
            <h6>Jumlah</h6>
        </th>
		<th style="border-right: 1px solid white; border-top: 1px solid white; border-bottom: 1px solid white;" rowspan="2">
		</th>		
        </tr>                      
    </thead>
    <tbody>
    <?php
    $no = 1; $total = 0; $nominal = 0;
    $sql ="SELECT p.kode, p.nama, p.biayatunai, p.biayasangu FROM tbl_pengeluaran AS p JOIN tbl_saldo AS s ON p.id_saldo=s.id_saldo WHERE s.tanggal='$tgl' ORDER BY id_pengeluaran DESC";
    $ret = $db->query($sql);                  
    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
    $nominal = $row['biayasangu'] + $row['biayatunai'];
    $total = $total + $nominal;
    ?>
        <tr>
        <td>
            <?php echo"$no"; ?>
        </td>
        <td>
            <?php echo"$row[nama]"; ?>
        </td>           
        <td>
            <?php echo"$row[kode]"; ?>
        </td>                                                               
        <td style="text-align:right">
            <?php echo number_format($nominal, 0, ",", "."); ?>
        </td>
		<td style="border-right: 1px solid white; border-bottom: 1px solid white;"></td>		
        </tr>
    <?php
    $no++;
    }                                      
    ?>
        <tr>
        <td colspan="3">
        </td>                       
        <td style="text-align:right">
            <?php echo "Rp " . number_format($total, 0, ",", "."); ?>
        </td>
		<td style="border-right: 1px solid white; border-bottom: 1px solid white;"></td>
        </tr>                    
    </tbody>                    
    </table>
    </div>
</div>