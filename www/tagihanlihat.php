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
  <link rel="shortcut icon" type="image/png" href="assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="assets/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="#" class="text-nowrap logo-img">
            <img src="assets/images/logos/dark-logo.svg" width="180" alt="" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <?php
          require_once("menu.php");
          ?>         
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                <!--<i class="ti ti-bell-ringing"></i>-->Semangat
                <div class="notification bg-primary rounded-circle"></div>
              </a>
            </li>
          </ul>
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop" data-target="#drop2" data-toggle="collapse"
                  aria-expanded="false">
                  <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                </a>
                <div class="dropdown-menu" id="drop2">
                  <div class="message-body">
                    <a href="profil.php" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">My Profile</p>
                    </a>                    
                    <a href="logout.php" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!--  Header End -->
      <div class="container-fluid">
        <!--  Row 1 -->       
        <div class="row">          
          <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body p-4">
                <div class="table-responsive">                
              <h6 class="card-title fw-semibold mb-4">
                <input type="hidden" id="kode" value="<?php echo"$_GET[id]"; ?>">          
                <input type="hidden" id="mitra" value="<?php echo"$_GET[mitra]"; ?>">
                <a href="laporantagihan.php" class="btn btn-outline-warning mx-3 mt-2"> Kembali</a>
                <button id="buat" data-toggle="modal" class="btn btn-outline-danger mx-3 mt-2"> Tambah</button>
                <a href="laporantagihancetak.php?id=<?php echo"$_GET[id]&mitra=$_GET[mitra]"; ?>" target="_blank" class="btn btn-outline-success mx-3 mt-2"> Cetak</a>
              </h6>
              <hr>
              <?php
                $sql ="SELECT kode, jenismuatan FROM tbl_suratjalan AS s JOIN tbl_tagihan AS t ON s.id_sj=t.idsj WHERE kode='$_GET[id]'";
                $data = $db->query($sql);                  
                $rows = $data->fetchArray(SQLITE3_ASSOC);
                echo "Nama Perusahaan : $rows[jenismuatan]<br> No. Tagihan : $rows[kode]";
                $sql ="SELECT ket FROM tbl_mitra WHERE mitra='$rows[jenismuatan]'";
                $data = $db->query($sql);                  
                $cek = $data->fetchArray(SQLITE3_ASSOC);
              ?>                            
              <hr>
              <table class="table table-bordered" id="datatabel">
                <thead class="text-dark fs-4">
                    <tr>
                    <th class="border-bottom-0">
                        <h6 class="fw-semibold mb-0">No</h6>
                    </th>                        
                    <th class="border-bottom-0">
                        <h6 class="fw-semibold mb-0">Nopol</h6>
                    </th>
                    <th class="border-bottom-0">
                        <h6 class="fw-semibold mb-0">Tanggal Kirim</h6>
                    </th>
                    <th class="border-bottom-0">
                        <h6 class="fw-semibold mb-0">NO. Rekap(shipment)</h6>
                    </th>
                    <?php
                    if($cek['ket']==1){
                    ?>
                    <th class="border-bottom-0">
                        <h6 class="fw-semibold mb-0">Berat</h6>
                    </th>
                    <?php
                    }
                    ?>
                    <th class="border-bottom-0">
                        <h6 class="fw-semibold mb-0">Keterangan</h6>
                    </th>
                    <th class="border-bottom-0">
                        <h6 class="fw-semibold mb-0">Action</h6>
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
                    <td class="border-bottom-0">
                        <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
                    </td>
                    <td class="border-bottom-0">
                        <p class="mb-0 fw-normal"><?php echo"$row[nopol]"; ?></p>
                    </td>
                    <td class="border-bottom-0">
                        <p class="mb-0 fw-normal"><?php echo"$tglkirim"; ?></p>
                    </td>
                    <td class="border-bottom-0">
                        <div class="d-flex align-items-center gap-2">
                        <p class="mb-0 fw-normal"><?php echo"$row[shipment]"; ?></p>                            
                        </div>
                    </td>
                    <?php
                    $berat = $berat + $row['berat'];
                    if($cek['ket']==1){
                    ?>
                    <td class="border-bottom-0">
                        <div class="d-flex align-items-center gap-2">
                        <p class="mb-0 fw-normal"><?php echo number_format($row['berat'], 0, ",", "."); ?></p>                           
                        </div> 
                    </td>
                    <?php
                    }
                    ?>
                    <td class="border-bottom-0">
                        <div class="d-flex align-items-center gap-2">
                        <p class="mb-0 fw-normal"><?php echo"$row[rutepulang]"; ?></p>                            
                        </div>
                    </td>      
                    <td class="border-bottom-0">
                        <a href="#" class="hapus" data-id="<?php echo"$row[idtagihan]"; ?>" title="Hapus"><i class="ti ti-trash"></i></a>                                  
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
                    <td class="border-bottom-0" colspan="<?php if($cek['ket']==1){ echo "4"; } ?>"></td>                                  
                    <td class="border-bottom-0">
                        <div class="d-flex align-items-center gap-2">
                        <p class="mb-0 fw-normal"><?php echo number_format($berat, 0, ",", "."); ?></p>                            
                        </div>
                    </td>                                          
                    <td class="border-bottom-0" colspan="2"></td>
                    </tr>
                <?php
                  }
                ?>
                </tbody>
                </table>
                </div>
              </div>
            </div>
          </div>
        </div>        

        <div class="modal fade" id="tambah" role="dialog">
          <div class="modal-dialog modal-md">
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title">Form Tambah Tagihan</h4>
                <a href="#" class="ti ti-close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                  </a>
              </div>
              <div class="modal-body">
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Kode Tagihan</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Masukan Kode Order" id="kode" value="<?php echo"$rows[kode]"; ?>" disabled autocomplete="off">
                  </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Nama Perusahaan</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Masukan Nama PengOrder" id="nama" value="<?php echo"$rows[jenismuatan]"; ?>" disabled autocomplete="off">
                  </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">No. Rekap (shipment)</label>                  
                  <div class="col-sm-10">
                    <select class="form-control" id="shipment">
                      <option value="">Pilih Shipment</option>
                    <?php
                    $replaced = str_replace('_', ' ', $_GET['mitra']);
                    echo "$replaced";
                    $sql ="SELECT id_sj, shipment FROM tbl_suratjalan WHERE jenismuatan='$replaced' AND id_sj NOT IN(SELECT idsj FROM tbl_tagihan)";
                    $nopol = $db->query($sql);                  
                    while($row = $nopol->fetchArray(SQLITE3_ASSOC) ) {
                    ?>
                      <option value="<?php echo"$row[id_sj]"; ?>"><?php echo"$row[shipment]"; ?></option>
                    <?php
                    }
                    ?>
                    </select>
                    <span id="notif" style="color:red;display:none;">Shipment Belum Dipilih</span>
                  </div>
                </div>                
              </div>
              <div class="modal-footer">
                <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary" id="simpan">Simpan</button>
              </div>              
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->
        
        <div class="py-6 px-6 text-center">
          <!--<p class="mb-0 fs-4">Design and Developed by <a href="https://adminmart.com/" target="_blank" class="pe-1 text-primary text-decoration-underline">AdminMart.com</a></p>-->
        </div>
      </div>
    </div>
  </div>
  <script src="assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script type="text/javascript">
   $("#buat").click(function(){
    $("#tambah").modal("show");
  })
  $(".hapus").click(function(){
    var id = $(this).attr("data-id");
    var kode = $("#kode").val();
    var mitra = $("#mitra").val();
    $.ajax({
        url : "tagihanget.php",
        method : "POST",
        data : {
          "id":id,
          "status":"hapus"
        },
        success: function(data){
          window.location = "tagihanlihat.php?id="+kode+"&mitra="+mitra;	
        }
      });    
  })
  $("#simpan").click(function(){
    var kode = $("#kode").val();
    var mitra = $("#mitra").val();
    var idsj = $("#shipment").val();
    if(idsj.length==""){
      $("#notif").show();
    }else{
    $.ajax({
      url : "tagihanget.php",
        method : "POST",
        data : {
          "kode":kode,
          "idsj":idsj,         
          "status":"simpan"
        },
        success: function(data){
          window.location = "tagihanlihat.php?id="+kode+"&mitra="+mitra;	
        }
      });
    }    
  })
  </script>
</body>

</html>