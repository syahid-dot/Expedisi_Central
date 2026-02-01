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
                  <h4>.:.Selamat Datang...!</h4>
                  <?php
                  $sql ="SELECT id_saldo FROM tbl_saldo WHERE ket=0";
                  $ret = $db->query($sql);                  
                  $row = $ret->fetchArray(SQLITE3_ASSOC);
                  if($row['id_saldo']==""){
                  ?>
                    Buku Kas Belum Di Buat<button id="buat" data-toggle="modal" class="btn btn-outline-primary mx-3 mt-2" style="background-color:green; color:black;"> Buat Kas</button>
                  <?php
                  }else{
                  ?>
                    Buku Kas Sudah Di Buat<button id="close" data-toggle="modal" class="btn btn-outline-primary mx-3 mt-2" style="background-color:red; color:black;"> Tutup Kas</button>
                  <?php
                  }
                  ?>
                  </br></br></br>
                  <h4>Lihat History atau Cetak Kas</h4><a href="homehistory.php" class="btn btn-outline-primary mx-3 mt-2"> Cetak Kas</a>                        
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="tambah" role="dialog">
          <div class="modal-dialog modal-md">
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title">Pembukaan Buku Kas...</h4>
                <a href="#" class="ti ti-close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                  </a>
              </div>
              <div class="modal-body">
                <?php $tgl = date("Y-m-d"); ?>
			        	<div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Tanggal Buku Kas</label>
                  <div class="col-sm-10">
                    <input type="date" class="form-control" placeholder="Masukan Masa Berlaku" id="tanggal" value="<?php echo"$tgl"; ?>" autocomplete="off">
                  </div>
                  <span id="ntanggal" style="color:red;display:none;">Tanggal Bukus Kas Belum Diisi</span>
                </div>                
              Langkah Awal Dalam PengOperasian Aplikasi....
              </div>
              <div class="modal-footer">
                <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary" id="lanjut">lanjut</button>
              </div>              
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->

          <div class="modal fade" id="closing" role="dialog">
          <div class="modal-dialog modal-md">
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title">Penutupan Buku Kas...</h4>
                <a href="#" class="ti ti-close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                  </a>
              </div>
              <div class="modal-body">
              Semua Transaksi Baik Pemasaukan Ataupun Pengeluaran Akan Dikunci....
              </div>
              <div class="modal-footer">
                <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary" id="proses">Proses</button>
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
  $("#lanjut").click(function(){
    var tanggal = $("#tanggal").val();
    if(tanggal.length==""){
      $("#ntanggal").show();
      $("#ntanggal").fadeOut(3000);
      $("#tanggal").focus();
    }else{
        $("#lanjut").prop("disabled",true);
        $("#animasi").show();
        $.ajax({
          url : "crud_home.php",
          method : "POST",
          data : {
            "tanggal":tanggal,
            "status":"lanjut"
          },
          success: function(data){
            window.location = "home.php"		
          }
        });
      }
  })
  $("#close").click(function(){
    $("#closing").modal("show");
  })
  $("#proses").click(function(){
      $("#animasi").show();
      $.ajax({
        url : "crud_home.php",
        method : "POST",
        data : {
          "status":"proses"
        },
        success: function(data){
          window.location = "home.php"		
        }
      });    
  })  
  </script>
</body>

</html>