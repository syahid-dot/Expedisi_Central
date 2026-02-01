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
                <div class="mb-3 row">
                  <div class="col-sm-2">
                <?php
                  $sql ="SELECT MAX(kode) AS kd FROM tbl_tagihan";
                  $ret = $db->query($sql);                  
                  $row = $ret->fetchArray(SQLITE3_ASSOC);
                  $urutan = (int) substr($row['kd'], 0, 6);
                  $urutan++;
                  $kd = sprintf("%06s", $urutan);
                ?>
                    <input type="text" class="form-control" id="kode" value="<?php echo"$kd"; ?>" autocomplete="off" readonly>
                  </div>
                  <div class="col-sm-3">
                    <select class="form-control" id="mitra">
                        <option value="">Pilih Mitra</option>
                      <?php
                      $sql ="SELECT mitra FROM tbl_mitra ORDER BY mitra ASC";
                      $mitra = $db->query($sql);                  
                      while($row = $mitra->fetchArray(SQLITE3_ASSOC) ) {
                      ?>
                        <option value="<?php echo"$row[mitra]"; ?>"><?php echo"$row[mitra]"; ?></option>
                      <?php
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-sm-3" id="datashipment">
                    <select class="form-control">
                        <option value="">Pilih No Shipment</option>
                    </select>
                  </div>
               </div>
              <hr>
              <h6 class="card-title fw-semibold mb-4"><a href="laporantagihan.php" class="btn btn-outline-danger mx-3 mt-2"> KEMBALI</a></h6>
              <hr>
              <div id="datatagihan">
                
              </div>
                </div>
              </div>
            </div>
          </div>
        </div>        

        <div class="py-6 px-6 text-center">
          <!--<p class="mb-0 fs-4">Design and Developed by <a href="https://adminmart.com/" target="_blank" class="pe-1 text-primary text-decoration-underline">AdminMart.com</a></p>-->
        </div>
      </div>
    </div>
  </div>
  <script src="assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script type="text/javascript">
  $("#mitra").change(function(){
    var kode = $("#kode").val();
    var mitra = $("#mitra").val();
    $.ajax({
        url : "tagihanget.php",
        method : "POST",
        data : {
          "kode":kode,
          "mitra":mitra,         
          "status":"shipment"
        },
        success: function(data){
            $("#mitra").prop("disabled",true);
            $("#datashipment").html(data);	
        }
      });    
  })
  </script>
</body>

</html>