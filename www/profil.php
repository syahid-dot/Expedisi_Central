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
                  <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Username Lama</label>
                    <div class="col-sm-3">
                      <input type="text" class="form-control" placeholder="Username Lama" id="userlama" autocomplete="off">
                    </div>
                  </div>
                  <span id="nuserlama" style="color:red;display:none;">Username Lama Belum Diisi</span>
                  <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Password Lama</label>
                    <div class="col-sm-3">
                      <input type="text" class="form-control" placeholder="Password Lama" id="passlama" autocomplete="off">
                    </div>
                  </div>
                  <span id="npasslama" style="color:red;display:none;">Password Lama Belum Diisi</span>
                  <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Username Baru</label>
                    <div class="col-sm-3">
                      <input type="text" class="form-control" placeholder="Username Baru" id="userbaru" autocomplete="off">
                    </div>
                  </div>
                  <span id="nuserbaru" style="color:red;display:none;">Username Baru Belum Diisi</span>
                  <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Password Baru</label>
                    <div class="col-sm-3">
                      <input type="text" class="form-control" placeholder="Username Baru" id="passbaru" autocomplete="off">
                    </div>
                  </div>
                  <span id="npassbaru" style="color:red;display:none;">Password Baru Belum Diisi</span>              
                  <span id="notif" style="color:red;display:none;">Username Atau Password Salah</span>
                  <div class="mb-3 row">
                    <div class="col-sm-3">
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="ubah">Ubah</button>
                      </div>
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
  $("#ubah").click(function(){
    var userlama = $("#userlama").val();
    var passlama = $("#passlama").val();
    var userbaru = $("#userbaru").val();
    var passbaru = $("#passbaru").val();
    if(userlama.length==""){
      $("#nuserlama").show();
      $("#nuserlama").fadeOut(3000);
      $("#userlama").focus();
    }else if(passlama.length==""){
      $("#npasslama").show();
      $("#npasslama").fadeOut(3000);
      $("#passlama").focus();
    }else if(userbaru.length==""){
      $("#nuserbaru").show();
      $("#nuserbaru").fadeOut(3000);
      $("#userbaru").focus();
    }else if(passbaru.length==""){
      $("#npassbaru").show();
      $("#npassbaru").fadeOut(3000);
      $("#passbaru").focus();
    }else{
      $("#animasix").show();
      $.ajax({
        url : "profilproses.php",
        method : "POST",
        data : {
          "userlama":userlama,
          "passlama":passlama,
          "userbaru":userbaru,
          "passbaru":passbaru
        },
        success: function(data){
          if(data=='sukses'){
            window.location = "logout.php"
          }else{
            $("#notif").show();
          }
        }
      });
    }
  })
  </script>
</body>

</html>