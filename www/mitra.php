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
  <title>Expedisi - Pengareb</title>
  <link rel="shortcut icon" type="image/png" href="assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="assets/css/styles.min.css" />
  <link rel="stylesheet" href="assets/css/dataTable.css" />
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
                <h5 class="card-title fw-semibold mb-4"><button id="buat" data-toggle="modal" class="btn btn-outline-primary mx-3 mt-2"> Tambah Mitra</button></h5>
                <div class="table-responsive">
                <span id="pesan" style="color:blue; font-size:16px;"><?php if(@$_SESSION['notif']!=""){ echo "$_SESSION[notif]"; $_SESSION['notif']=""; } ?></span>
                  <table id="datatabel">
                    <thead class="text-dark fs-4">
                      <tr>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">No</h6>
                        </th>                        
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Nama Mitra</h6>
                        </th>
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
                    $no = 1;
                    $sql ="SELECT * FROM tbl_mitra ORDER BY idmitra DESC";
                    $ret = $db->query($sql);                  
                    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
                    ?>
                      <tr>
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
                        </td>
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$row[mitra]"; ?></p>
                        </td>
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php if($row['ket']==1){ echo"Tonase Dihitung"; }else{ echo"Tonase Tidak Dihitung"; } ?></p>
                        </td>                        
                        <td class="border-bottom-0">
                          <a href="#edit" data-toggle="modal" data-id="<?php echo"$row[idmitra]#$row[mitra]#$row[ket]"; ?>" title="Edit"><i class="ti ti-pencil"></i></a>
                          <a href="#hapus" data-toggle="modal" data-id="<?php echo"$row[idmitra]#$row[mitra]#$row[ket]"; ?>" title="Hapus"><i class="ti ti-trash"></i></a>                                                
                        </td>
                      </tr> 
                    <?php
                    $no++;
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
                <h4 class="modal-title">Form Mitra</h4>
                <a href="#" class="ti ti-close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                  </a>
              </div>
              <div class="modal-body">
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Nama Mitra</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Masukan Nama Mitra" id="nama" autocomplete="off">
                  </div>
                </div>
                <span id="nnama" style="color:red;display:none;">Form Nama Mitra Belum Diisi</span>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Hitung Tonase</label>
                  <div class="col-sm-10">
                    <select class="form-control" id="ton">
                      <option value="">Pilih Tonase</option>
                      <option value="1">Iya Tonase Dihitung</option>
                      <option value="0">Tidak, Tonase Tidak Hitung</option>
                    </select>
                  </div>
                </div>                
                <span id="nton" style="color:red;display:none;">Form Tonase Belum Dipilih</span></br>
                <span>Pilih Iya Tonase Dihitung, Jika memang Tonasenya Dihitung..!</span>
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

          <div class="modal fade" id="edit" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Form Ubah Data</h4>
              <a href="#" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </a>
            </div>
            <div class="modal-body">
              <input type="hidden" id="idedit">
              <p>Nama Mitra : </p>
              <input type="text" id="namaedit" class="form-control" placeholder="Nama Mitra"><br>
              <span id="nnamaedit" style="color:red;display:none;">Nama Mitra Belum Diisi</span>           
              <select class="form-control" id="tonedit">
                <option value="">Pilih Tonase</option>
                <option value="1">Iya Tonase Dihitung</option>
                <option value="0">Tidak, Tonase Tidak Hitung</option>
              </select>                            
              <span id="ntonedit" style="color:red;display:none;">Form Tonase Belum Dipilih</span></br>
              <span>Pilih Iya Tonase Dihitung, Jika memang Tonasenya Dihitung..!</span>              
            </div>
            <div class="modal-footer">
              <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
              <button type="submit" class="btn btn-primary" id="prosesedit">Ubah</button>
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
              <input type="hidden" id="idhapus">
              <p>Yakin Mau Dihapus..? : </p><p id="namahapus"></p>
            </div>
            <div class="modal-footer">
              <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
              <button type="submit" class="btn btn-primary" id="proseshapus">hapus</button>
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
  <script src="assets/js/dataTables.min.js"></script>
  <script type="text/javascript">
  $("#pesan").fadeOut(5000);
  $('#datatabel').DataTable();    
  $("#buat").click(function(){
    $("#tambah").modal("show");
  })
  $("#simpan").click(function(){
    var nama = $("#nama").val();
    var ton = $("#ton").val();
    if(nama.length==""){
      $("#nnama").show();
      $("#nnama").fadeOut(3000);
      $("#nama").focus();
    }else if(ton.length==""){
      $("#nton").show();
      $("#nton").fadeOut(3000);
      $("#ton").focus();
    }else{
      $("#simpan").prop("disabled",true);
      $("#animasi").show();
      $.ajax({
        url : "crud_mitra.php",
        method : "POST",
        data : {
          "nama":nama,
          "ton":ton,          
          "status":"simpan"
        },
        success: function(data){
          window.location = "mitra.php"		
        }
      });
    }
  })
  $('#edit').on('show.bs.modal', function (e) {
    var rowid = $(e.relatedTarget).data('id');
    var tmp = rowid.split("#");
      $('#idedit').val(tmp[0]);		
      $('#namaedit').val(tmp[1]);
      $('#tonedit').val(tmp[2]);
  })
  $("#prosesedit").click(function(){
    var id = $("#idedit").val();
    var nama = $("#namaedit").val();
    var ton = $("#tonedit").val();
    if(nama.length==""){
      $("#nnamaedit").show();
      $("#nnamaedit").fadeOut(3000);
      $("#namaedit").focus();
    }else if(ton.length==""){
      $("#ntonedit").show();
      $("#ntonedit").fadeOut(3000);
      $("#tonedit").focus();
    }else{
      $("#prosesedit").prop("disabled",true);
      $("#animasi").show();
      $.ajax({
        url : "crud_mitra.php",
        method : "POST",
        data : {
          "id":id,  
          "nama":nama,
          "ton":ton,
          "status":"edit"
        },
        success: function(data){
          window.location = "mitra.php"		
        }
      });
    }
  })
  $('#hapus').on('show.bs.modal', function (e) {
    var rowid = $(e.relatedTarget).data('id');
    var tmp = rowid.split("#");
      $('#idhapus').val(tmp[0]);		
      $('#namahapus').html(tmp[1]);	
  })
  $("#proseshapus").click(function(){
    var id = $("#idhapus").val();   
      $("#proseshapus").prop("disabled",true);
      $("#animasi").show();
      $.ajax({
        url : "crud_mitra.php",
        method : "POST",
        data : {
          "id":id,          
          "status":"hapus"
        },
        success: function(data){
          window.location = "mitra.php"		
        }
      });
  })
  </script>
</body>

</html>