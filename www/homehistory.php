<?php
date_default_timezone_set("Asia/Jakarta");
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
  <style>
    table, td, th {
      border: 1px solid;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }
  </style>  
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
                  <div class="col-sm-3">
                    <input type="date" class="form-control" id="tanggal" autocomplete="off">
                  </div>
                  <div class="col-sm-3">
                    <button class="btn btn-primary" id="proses">Proses</button>
                  </div>
                </div>
                <span id="notif" style="color:red; display:none;">Form Tidak Boleh Kosong</span>
                <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>                
                <div id="datalaporan">
                <?php
                setlocale(LC_ALL, 'id_ID');
                $date= date("Y-m-d");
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
				$sql ="SELECT SUM(pemasukantunai) AS tunai, SUM(pemasukansangu) AS sangu, SUM(pengeluarantunai) AS klrtunai, SUM(pengeluaransangu) AS klrsangu, kode FROM tbl_saldo WHERE tanggal='$date' ORDER BY id_saldo DESC LIMIT 0,1";
				$ret = $db->query($sql);                  
				$kas = $ret->fetchArray(SQLITE3_ASSOC);
				$saldo=0; 
				$msk =  $kas['tunai'] + $kas['sangu'];
				$klr =  $kas['klrtunai'] + $kas['klrsangu'];
				$saldo = $msk - $klr;                 
                ?>
                <div class="mb-3 row">
                  <div class="col-sm-4">
                    <?php
                    echo "Hari : "; echo $daftar_hari[$hari]; echo"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tanggal : $tmp";
                    ?>
                  </div>
                  <div class="col-sm-4" align="center">
                    <b>BUKU KAS</b>
                  </div>
                  <div class="col-sm-4">
                  <?php
                    echo "No : $kas[kode] &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Saldo : "; echo "Rp " . number_format($saldo, 0, ",", ".");
                    ?>
                  </div>
                  <div class="col-sm-6">
                  <table class="table table-collapse">
                    <thead class="text-dark fs-4">
                      <tr>
                        <th class="border-bottom-0" colspan="4">
                          <h6 class="fw-semibold mb-0">PEMASUKAN</h6>
                        </th>
                      <tr>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">No</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Keterangan</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Ref</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Jumlah</h6>
                        </th>                                    
                      </tr>                      
                    </thead>
                    <tbody>
                    <?php
                    $no = 1; $total = 0; $nominal = 0;
                    $tgl = date("Y-m-d");
                    $sql ="SELECT m.kode, m.keterangan, m.tunai, m.sangu FROM tbl_kasmasuk AS m JOIN tbl_saldo AS s ON m.id_saldo=s.id_saldo WHERE s.tanggal='$tgl' ORDER BY id_kasmasuk DESC";
                    $ret = $db->query($sql);                  
                    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
                    $nominal = $row['sangu'] + $row['tunai'];
                    $total = $total + $nominal;
                    ?>
                      <tr>
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
                        </td>
                        <td class="border-bottom-0">
                          <div class="d-flex align-items-center gap-2">
                            <p class="mb-0 fw-normal"><?php echo"$row[keterangan]"; ?></p>                            
                          </div>
                        </td>                         
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$row[kode]"; ?></p>
                        </td>                                                                 
                        <td class="border-bottom-0">
                          <div class="d-flex align-items-center gap-2">
                            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($nominal, 0, ",", "."); ?></p>                            
                          </div>
                        </td>                        
                      </tr>
                    <?php
                    $no++;
                    }                                        
                    ?>
                      <tr>
                        <td colspan="3">
                        </td>                       
                        <td>
                          <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($total, 0, ",", "."); ?></p>
                        </td>
                      </tr>                    
                    </tbody>                     
                  </table>                    
                  </div>
                  <div class="col-sm-6">
                  <table class="table table-collapse">
                    <thead class="text-dark fs-4">
                      <tr>
                        <th class="border-bottom-0" colspan="4">
                          <h6 class="fw-semibold mb-0">PENGELUARAN</h6>
                        </th>                                  
                      </tr>
                      <tr>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">No</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Keterangan</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Ref</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Jumlah</h6>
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
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
                        </td>
                        <td class="border-bottom-0">
                          <div class="d-flex align-items-center gap-2">
                            <p class="mb-0 fw-normal"><?php echo"$row[nama]"; ?></p>                            
                          </div>
                        </td>                         
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$row[kode]"; ?></p>
                        </td>                                                                 
                        <td class="border-bottom-0">
                          <div class="d-flex align-items-center gap-2">
                            <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($nominal, 0, ",", "."); ?></p>                            
                          </div>
                        </td>                        
                      </tr>
                    <?php
                    $no++;
                    }                                      
                    ?>
                      <tr>
                        <td colspan="3">
                        </td>                       
                        <td>
                          <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($total, 0, ",", "."); ?></p>
                        </td>
                      </tr>                    
                    </tbody>                    
                  </table>
                  </div>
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
  $("#proses").click(function(){
    var tanggal = $("#tanggal").val();
    if(tanggal.length==""){
      $("#notif").show();
      $("#notif").fadeOut(3000);
      $("#tanggal").focus();
    }else{
      $("#animasi").show();
      $.ajax({
        url : "homeshow.php",
        method : "POST",
        data : {
          "tanggal":tanggal
        },
        success: function(data){
          $("#animasi").hide();
          $("#datalaporan").html(data);
        }
      });
    }
  })
  </script>
</body>