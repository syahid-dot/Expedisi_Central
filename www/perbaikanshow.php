<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
require_once('koneksi.php');
$awal = explode("-",$_POST['dari']);
$dari = $awal[2]."-".$awal[1]."-".$awal[0];
$akhir = explode("-",$_POST['sampai']);
$sampai = $akhir[2]."-".$akhir[1]."-".$akhir[0];
    $sql ="SELECT id_perbaikan FROM tbl_perbaikan WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]' ORDER BY tanggal DESC";
    $row = $db->query($sql);                  
    $cek = $row->fetchArray(SQLITE3_ASSOC);
    if($cek['id_perbaikan']!=""){
?>
    <a href="perbaikancetak.php?<?php echo"dari=$_POST[dari]&sampai=$_POST[sampai]&nopol=$_POST[nopol]"; ?>" target="_blank" class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
<h4 align="center">BUKU PERBAIKAN CENTRAL JAYA TRANSPORT</h4>
<p align="center"><?php echo" Nopol : $_POST[nopol] Dari $dari Sampai $sampai"; ?></p>
<table class="table table-bordered">
    <thead class="text-dark fs-4">
		<tr>
		<th class="border-bottom-0">
			<h6 class="fw-semibold mb-0">No</h6>
		</th>                        
		<th class="border-bottom-0">
			<h6 class="fw-semibold mb-0">Tanggal</h6>
		</th>
		<th class="border-bottom-0">
			<h6 class="fw-semibold mb-0">Nopol</h6>
		</th>
		<th class="border-bottom-0">
			<h6 class="fw-semibold mb-0">Banyak</h6>
		</th>
		<th class="border-bottom-0">
			<h6 class="fw-semibold mb-0">Jenis Perbaikan</h6>
		</th>
		<th class="border-bottom-0">
			<h6 class="fw-semibold mb-0">Biaya</h6>
		</th>                                                                             
		<th class="border-bottom-0">
			<h6 class="fw-semibold mb-0">Action</h6>
		</th>             
		</tr>
    </thead>
    <tbody>
    <?php
    $no = 1; $biaya=0; $banyak=0;
    $sql ="SELECT id_perbaikan, id_pengganti, tanggal, nopol, nama, nominal FROM tbl_perbaikan WHERE nopol='$_POST[nopol]' AND tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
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
		<td class="border-bottom-0">
				<p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
			</td>
			<td class="border-bottom-0">
				<p class="mb-0 fw-normal"><?php echo"$tgl"; ?></p>
			</td>                      
			<td class="border-bottom-0">
				<div class="d-flex align-items-center gap-2">
				<p class="mb-0 fw-normal"><?php echo"$row[nopol]"; ?></p>                            
				</div>
			</td>
			<td class="border-bottom-0">
				<div class="d-flex align-items-center gap-2">
				<p class="mb-0 fw-normal"><?php echo"$banyak"; ?></p>                            
				</div>
			</td>
			<td class="border-bottom-0">
				<div class="d-flex align-items-center gap-2">
				<p class="mb-0 fw-normal"><?php echo"$row[nama]"; ?></p>                            
				</div>
			</td>                       
			<td class="border-bottom-0">
				<div class="d-flex align-items-center gap-2">
				<p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['nominal'], 0, ",", "."); ?></p>                            
				</div>
			</td>
			<td class="border-bottom-0">
				<a href="#edit" data-toggle="modal" data-id="<?php if($row['id_pengganti']==0){ echo"$row[id_perbaikan]"; } ?>" title="Edit"><i class="ti ti-pencil"></i></a>
				<a href="#hapus" data-toggle="modal" data-id="<?php if($row['id_pengganti']==0){ echo"$row[id_perbaikan]"; } ?>" title="Hapus"><i class="ti ti-trash"></i></a>                                                  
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
		  <td></td>
		</tr>
    </tbody>
</table>