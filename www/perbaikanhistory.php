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
              <?php
              $bulan = date("F Y",strtotime(' -1 month'));
              echo"Bulan $bulan";
              ?>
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
                  $bln = date("m",strtotime(' -1 month'));
                  $thn = date("Y",strtotime(' -1 month'));
                  $jumlah = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
                    if($jumlah<10){
                      $jumlah = "0".$jumlah;
                    }				  
                  $awal = $thn."-".$bln."-01";
                  $akhir = $thn."-".$bln."-".$jumlah;
                  $no = 1; $biaya=0; $banyak=0;
                  $sql ="SELECT id_perbaikan, id_pengganti, tanggal, nopol, nama, nominal FROM tbl_perbaikan WHERE tanggal BETWEEN '$awal' AND '$akhir'";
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
                </div>
                </div>
              </div>
            </div>
          </div>
        </div>       

        <div class="modal fade" id="edit" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Form Edit Data</h4>
              <a href="#" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </a>
            </div>
            <div class="modal-body">
              <div class="dataedit"></div>
            </div>				
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->

          <div class="modal fade" id="hapus" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Prose Penghapusan Data</h4>
              <a href="#" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </a>
            </div>
            <div class="modal-body">
              <div class="datahapus"></div>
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
  $('#edit').on('show.bs.modal', function (e) {
    var rowid = $(e.relatedTarget).data('id');
      $.ajax({
        url : "perbaikanedit.php",
        method : "POST",
        data : {"id":rowid},
        success: function(data){
          $(".dataedit").html(data);		
        }
      })
  })
  $('#hapus').on('show.bs.modal', function (e) {
    var rowid = $(e.relatedTarget).data('id');
      $.ajax({
        url : "perbaikanhapus.php",
        method : "POST",
        data : {"id":rowid},
        success: function(data){
          $(".datahapus").html(data);		
        }
      })
  })
  $("#proses").click(function(){
    var dari = $("#dari").val();
    var sampai = $("#sampai").val();
    var nopol = $("#nopol").val();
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
        url : "perbaikanshow.php",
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