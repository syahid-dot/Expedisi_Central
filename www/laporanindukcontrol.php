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
              <a class="nav-link" href="javascript:void(0)">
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
                    <input type="date" class="form-control" id="dari" autocomplete="off">
                  </div>
                  <div class="col-sm-2">
                    <input type="date" class="form-control" id="sampai" autocomplete="off">
                  </div>
                  <div class="col-sm-2">
                    <select class="form-control" id="nopol">
                        <option value="">Pilih Nopol Truck</option>
                      <?php
                      $sql ="SELECT * FROM tbl_nopol ORDER BY nopolx ASC";
                      $nopol = $db->query($sql);                  
                      while($row = $nopol->fetchArray(SQLITE3_ASSOC) ) {
                      ?>
                        <option value="<?php echo"$row[nopolx]"; ?>"><?php echo"$row[nopolx]"; ?></option>
                      <?php
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-sm-2">
                    <button class="btn btn-primary" id="proses">Proses</button>
                  </div>
               </div>
              <span id="notif" style="color:red; display:none;">Form Tidak Boleh Kosong</span>
              <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
              <hr>
              <div id="datalaporan">
              <h4 align="center">INDUK KONTROL DOKUMEN</h4>
              <?php
              $bulan = date("F Y");
              echo"Bulan $bulan";
              ?>
                <table class="table table-bordered">
                  <thead class="text-dark fs-4">
                      <tr>
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">No</h6>
                      </th>
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">TANGGAL</h6>
                      </th>
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">S.P</h6>
                      </th>
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">TANGGAL KIRIM</h6>
                      </th>
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">SHIPMENT</h6>
                      </th>                      
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">BIAYA PERJALANAN</h6>
                      </th>
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">BIAYA BM</h6>
                      </th>
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">ONGKOS</h6>
                      </th>
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">NO REKAP INDUK</h6>
                      </th>
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">KETERANGAN</h6>
                      </th>
                      <th class="border-bottom-0" rowspan="2">
                          <h6 class="fw-semibold mb-0">TONASE</h6>
                      </th>
                      <th class="border-bottom-0" colspan="2">
                          <h6 class="fw-semibold mb-0">PARAF</h6>
                      </th>
                      </tr>
                      <tr>                                            
                      <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">DIREKSI</h6>
                      </th>
                      <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">KONTROL</h6>
                      </th>
                      </tr>                      
                  </thead>
                  <tbody>
                  <?php
                  $bln = date("m"); $thn = date("Y");
                  $jumlah = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
                  if($jumlah<10){
                    $jumlah = "0".$jumlah;
                  } 				  
                  $awal = $thn."-".$bln."-01";
                  $akhir = $thn."-".$bln."-".$jumlah;
                  $no = 1; $berat=0; $datang=0; $pulang=0; $ongkos=0;
                  $sql ="SELECT id_sj, no_sj, status_armada, masa_berlaku, uang_berangkat, isimuatan, shipment, berat, tgl_kirim, uang_pulang, ongkos FROM tbl_suratjalan WHERE masa_berlaku BETWEEN '$awal' AND '$akhir' AND tgl_kirim!=''";
                  $ret = $db->query($sql);                  
                  while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
                  $berat = $berat + $row['berat'];
                  $datang = $datang + $row['uang_berangkat'];
                  $pulang = $pulang + $row['uang_pulang'];
                  $ongkos = $ongkos + $row['ongkos'];
                  $tmp = explode("-",$row['masa_berlaku']);
                  $masa = $tmp[2]."-".$tmp[1]."-".$tmp[0];
                  $tmp = explode("-",$row['tgl_kirim']);
                  $kirim = $tmp[2]."-".$tmp[1]."-".$tmp[0];

                  $sqlt ="SELECT kode FROM tbl_tandaterima WHERE id_sj='$row[id_sj]'";
                  $rett = $db->query($sqlt);                  
                  $tt = $rett->fetchArray(SQLITE3_ASSOC);
                  ?>
                      <tr>
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
                      </td>
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$masa"; ?></p>
                      </td>
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$row[status_armada].$row[no_sj]"; ?></p>
                      </td>
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$kirim"; ?></p>
                      </td>
                      
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$row[shipment]"; ?></p>
                      </td>                      
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['uang_berangkat'],0,',','.'); ?></p>
                      </td>                      
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['uang_pulang'],0,',','.'); ?></p>
                      </td>                      
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo "Rp " . number_format($row['ongkos'],0,',','.'); ?></p>
                      </td>
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php if($tt['kode']!=""){ echo "A.$tt[kode]"; } ?></p>
                      </td>
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$row[isimuatan]"; ?></p>
                      </td>
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$row[berat] KG"; ?></p>
                      </td>
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"></p>
                      </td>
                      <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"></p>
                      </td>                    
                      </tr>
                  <?php
                  $no++;
                  }
                  ?>
                  </tbody>
                </table>
                <table>
                <tbody>
                  <tr>
                    <td>
                      <p class="mb-0 fw-normal">REKAP BIAYA PERJALANAN</p>
                    </td>
                    <td> : </td>
                    <td><?php echo "Rp " . number_format($datang,0,',','.'); ?></td>                    
                  </tr>
                  <tr>
                    <td>
                      <p class="mb-0 fw-normal">REKAP BIAYA BONGKAR MUAT</p>
                    </td>
                    <td> : </td>
                    <td><?php echo "Rp " . number_format($pulang,0,',','.'); ?></td>
                  </tr>
                  <tr>
                    <td>
                      <p class="mb-0 fw-normal">REKAP ONGKOS</p>
                    </td>
                    <td> : </td>
                    <td><?php echo "Rp " . number_format($ongkos,0,',','.'); ?></td>
                  </tr>               
                  <tr>
                    <td>
                      <p class="mb-0 fw-normal">REKAP PENERIMAAN LAIN-LAIN</p>
                    </td>
                    <td> : </td>
                    <td></td>
                  </tr>
                  <tr>
                    <td>
                      <p class="mb-0 fw-normal">REKAP PENGELUARAN LAIN-LAIN</p>
                    </td>
                    <td> : </td>
                    <td></td>
                  </tr>              
              </tbody>
              </table>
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
    var dari = $("#dari").val();
    var sampai = $("#sampai").val();
    var nopol = $("#nopol").val();
    var kota = $("#kota").val();
    if(dari.length==""){
      $("#notif").show();
      $("#notif").fadeOut(3000);
      $("#dari").focus();
    }else if(sampai.length==""){
      $("#notif").show();
      $("#notif").fadeOut(3000);
      $("#sampai").focus();
    }else if(nopol.length==""){
      $("#notif").show();
      $("#notif").fadeOut(3000);
      $("#nopol").focus();
    }else{
      $("#animasi").show();
      $.ajax({
        url : "laporanindukcontrolshow.php",
        method : "POST",
        data : {
          "dari":dari,
          "sampai":sampai,
          "nopol":nopol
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

</html>