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
    $sql ="SELECT id_sj FROM tbl_suratjalan WHERE masa_berlaku BETWEEN '$_POST[dari]' AND '$_POST[sampai]'";
    $row = $db->query($sql);                  
    $cek = $row->fetchArray(SQLITE3_ASSOC);
    if($cek['id_sj']!=""){
?>
    <a href="laporanumumcetak.php?<?php echo"dari=$_POST[dari]&sampai=$_POST[sampai]"; ?>" target="_blank" class="btn btn-primary">Cetak</a>
<?php
    }
?>
    <hr>
    <h4 align="center">BUKU EXPEDISI CENTRAL JAYA TRANSPORT</h4>
    <p align="center"><?php echo"Dari $dari Sampai $sampai"; ?></p>
    <table class="table table-bordered">
        <thead class="text-dark fs-4">
            <tr>
            <th class="border-bottom-0" rowspan="2">
                <h6 class="fw-semibold mb-0">No</h6>
            </th>                        
            <th class="border-bottom-0" rowspan="2">
                <h6 class="fw-semibold mb-0">Nopol & Supir</h6>
            </th>
            <th colspan="5">
                <h6 class="fw-semibold mb-0">BERANGKAT</h6>
            </th>
            <th colspan="3">
                <h6 class="fw-semibold mb-0">By PERJALANAN</h6>
            </th>
            <th colspan="3">
                <h6 class="fw-semibold mb-0">PULANG</h6>
            </th>
            <th colspan="4">
                <h6 class="fw-semibold mb-0">LAIN - LAIN</h6>
            </th>                
            </tr>
            <tr>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Tanggal</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">NO. SP</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">NO. TT</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Route Muatan</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">RIT / TRUCK</h6>
            </th>                        
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">JUMLAH</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Tanggal Pulang</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">No.Rekap / Tanggal Kirim</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Route Muatan</h6>
            </th>                      
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">JUMLAH</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">BERAT</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">TANDA TERIMA</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">PARAF</h6>
            </th>
            </tr>
        </thead>
        <tbody>
    <?php
    $no = 1;
    $sql ="SELECT id_sj, no_sj, tanggal, kode_order, status_armada, nopol, supir, rutetujuan, uang_berangkat, tgl_pulang, shipment, tgl_kirim, berat, rutepulang, uang_pulang FROM tbl_suratjalan WHERE masa_berlaku BETWEEN '$_POST[dari]' AND '$_POST[sampai]' ORDER BY tgl_kirim DESC LIMIT 0,150";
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
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$row[nopol] & $row[supir]"; ?></p>
        </td>
        <td class="border-bottom-0">
            <p class="mb-0 fw-normal"><?php echo"$tgl"; ?></p>
        </td>
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo"$row[no_sj]"; ?></p>                            
            </div>
        </td>
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo"$row[status_armada].$row[kode_order]"; ?></p>                            
            </div>
        </td>                
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo"$row[rutetujuan]"; ?></p>                            
            </div>
        </td>
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal">1</p>                            
            </div>
        </td>                        
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['uang_berangkat'],0,',','.'); ?></p>                            
            </div>
        </td>
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo"$tglpulang"; ?></p>                            
            </div>
        </td>
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo"$row[shipment] / $tglkirim"; ?></p>                            
            </div>
        </td>
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo"$row[rutepulang]"; ?></p>                            
            </div>
        </td>                  
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['uang_pulang'],0,',','.'); ?></p>                            
            </div>
        </td>
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <p class="mb-0 fw-normal"><?php echo "$row[berat] KG"; ?></p>                            
            </div>
        </td>
        <td class="border-bottom-0">
            <div class="d-flex align-items-center gap-2">
            <?php if($rowtt['id_tt']!=""){ echo"A.$rowtt[kode]"; } ?>                        
            </div>
        </td>
        <td class="border-bottom-0">
            
        </td>
        </tr> 
    <?php
    $no++;
    }                
    ?>
    </tbody>
    </table>