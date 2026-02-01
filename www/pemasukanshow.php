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
    $sql ="SELECT * FROM tbl_kasmasuk WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
    $row = $db->query($sql);                  
    $cek = $row->fetchArray(SQLITE3_ASSOC);
    if($cek['id_kasmasuk']!=""){
?>
    <a href="pemasukancetak.php?<?php echo"dari=$_POST[dari]&sampai=$_POST[sampai]"; ?>" target="_blank" class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
    <h4 align="center">REKAP PEMASUKAN</h4>
    <p align="center"><?php echo"Dari $dari Sampai $sampai"; ?></p>
    <table class="table table-collapse">
        <thead class="text-dark fs-4">
            <tr>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">No</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Kode</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Tanggal</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Keterangan</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Kas Tunai</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Kas Sangu</h6>
            </th>                                          
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Action</h6>
            </th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1; $tunai = 0; $sangu = 0;
        $sql ="SELECT * FROM tbl_kasmasuk WHERE tanggal BETWEEN '$_POST[dari]' AND '$_POST[sampai]' ORDER BY tanggal DESC LIMIT 0,500";
        $ret = $db->query($sql);                  
        while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
        $tmp = explode("-",$row['tanggal']);
        $tgl = $tmp[2]."-".$tmp[1]."-".$tmp[0];
        $tunai = $tunai + $row['tunai'];
        $sangu = $sangu + $row['sangu'];
        ?>
            <tr>
            <td class="border-bottom-0">
                <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
            </td>
            <td class="border-bottom-0">
                <p class="mb-0 fw-normal"><?php echo"$row[kode]"; ?></p>
            </td>
            <td class="border-bottom-0">
                <p class="mb-0 fw-normal"><?php echo"$tgl"; ?></p>
            </td>                      
            <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                <p class="mb-0 fw-normal"><?php echo"$row[keterangan]"; ?></p>                            
                </div>
            </td>                       
            <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['tunai'], 0, ",", "."); ?></p>                            
                </div>
            </td>
            <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['sangu'], 0, ",", "."); ?></p>                            
                </div>
            </td>                 
            <td class="border-bottom-0">
                <a href="#edit" data-toggle="modal" data-id="<?php echo"$row[id_kasmasuk]"; ?>" title="Edit"><i class="ti ti-pencil"></i></a>
                <a href="#hapus" data-toggle="modal" data-id="<?php echo"$row[id_kasmasuk]"; ?>" title="Hapus"><i class="ti ti-trash"></i></a>                                                  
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
              <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($tunai, 0, ",", "."); ?></p>
            </td>
            <td>
              <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($sangu, 0, ",", "."); ?></p>
            </td>
            <td>
              <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($total, 0, ",", "."); ?></p>
            </td>
          </tr>          
        </tbody>
        </table>