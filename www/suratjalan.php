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
              <?php
              $sql ="SELECT id_saldo FROM tbl_saldo WHERE ket=0";
              $ret = $db->query($sql);                  
              $row = $ret->fetchArray(SQLITE3_ASSOC);
              if($row['id_saldo']!=""){
              ?>
                <h5 class="card-title fw-semibold mb-4">
                  <button id="buat" data-toggle="modal" class="btn btn-outline-primary mx-3 mt-2"> Buat Surat Jalan</button>
                  <button id="buattt" data-toggle="modal" class="btn btn-outline-danger mx-3 mt-2"> Buat Tanda Terima</button></h5>
              <?php
              }
              ?>
                <div class="table-responsive">
                <span id="pesan" style="color:blue; font-size:16px;"><?php if(@$_SESSION['notif']!=""){ echo "$_SESSION[notif]"; $_SESSION['notif']=""; } ?></span>
                  <table id="datatabel">
                    <thead class="text-dark fs-4">
                      <tr>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">No</h6>
                        </th>                        
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Nopol & Supir</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Masa Berlaku</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">NO. SP</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">NO. TT</h6>
                        </th>                                                       
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Pengorder</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Tujuan</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Keterangan</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">TT</h6>
                        </th>
                        <th class="border-bottom-0">
                          <h6 class="fw-semibold mb-0">Action</h6>
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    $sql ="SELECT id_sj, no_sj, kode_order, pengorder, tanggal, status_armada, nopol, supir, rutetujuan, masa_berlaku, shipment, tgl_kirim FROM tbl_suratjalan ORDER BY masa_berlaku DESC LIMIT 0,500";
                    $ret = $db->query($sql);                  
                    while($row = $ret->fetchArray(SQLITE3_ASSOC) ) {
                    $tmp = explode("-",$row['masa_berlaku']);
                    $masa = $tmp[2]."-".$tmp[1]."-".$tmp[0];

                    $sqltt ="SELECT id_tt FROM tbl_tandaterima WHERE id_sj='$row[id_sj]'";
                    $rettt = $db->query($sqltt);
                    $rowtt = $rettt->fetchArray(SQLITE3_ASSOC);
                    ?>
                      <tr>
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$no"; ?></p>
                        </td>
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$row[nopol] & $row[supir]"; ?></p>
                        </td>
                        <td class="border-bottom-0">
                          <p class="mb-0 fw-normal"><?php echo"$masa"; ?></p>
                        </td>
                        <td class="border-bottom-0">
                          <div class="d-flex align-items-center gap-2">
                            <p class="mb-0 fw-normal"><?php echo"$row[status_armada].$row[no_sj]"; ?></p>                            
                          </div>
                        </td>
                        <td class="border-bottom-0">
                          <div class="d-flex align-items-center gap-2">
                            <p class="mb-0 fw-normal"><?php echo"$row[kode_order]"; ?></p>                            
                          </div>
                        </td>
                        <td class="border-bottom-0">
                          <div class="d-flex align-items-center gap-2">
                            <p class="mb-0 fw-normal"><?php echo"$row[pengorder]"; ?></p>                            
                          </div>
                        </td>
                        <td class="border-bottom-0">
                          <div class="d-flex align-items-center gap-2">
                            <p class="mb-0 fw-normal"><?php echo"$row[rutetujuan]"; ?></p>                            
                          </div>
                        </td>
                        <td class="border-bottom-0">
                          <?php
                            if($row['shipment']=="" and $row['tgl_kirim']==""){ echo"Perjalanan"; }else{ echo"Kembali"; }
                          ?>
                        </td>
                        <td class="border-bottom-0">
                          <div class="d-flex align-items-center gap-2">
                            <?php if($rowtt['id_tt']!=""){ ?> <a href="tandaterimacetak.php?id=<?php echo"$rowtt[id_tt]"; ?>" target="_blank"><i class="ti ti-printer"></i></a> <?php } ?>
                          </div>
                        </td>                        
                        <td class="border-bottom-0">
                          <a href="#edit" data-toggle="modal" data-id="<?php echo"$row[id_sj]"; ?>" title="Edit"><i class="ti ti-pencil"></i></a>
                          <a href="#hapus" data-toggle="modal" data-id="<?php echo"$row[id_sj]"; ?>" title="Hapus"><i class="ti ti-trash"></i></a>
                          <a href="suratjalanprint.php?id=<?php echo"$row[id_sj]"; ?>" target="_blank" title="print"><i class="ti ti-printer"></i></a>
                          <?php
                            if($row['shipment']!="" and $row['tgl_kirim']!=""){ echo""; }else{ ?> <a href="#pulang" data-toggle="modal" data-id="<?php echo"$row[id_sj]"; ?>" title="Pulang"><i class="ti ti-reload"></i></a> <?php }
                          ?>                          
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
                <h4 class="modal-title">Form Surat Jalan</h4>
                <a href="#" class="ti ti-close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                  </a>
              </div>
              <div class="modal-body">
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Kode Order</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Masukan Kode Order" id="kode" autocomplete="off">
                  </div>
                </div>
                <span id="nkode" style="color:red;display:none;">Kode Order Belum Diisi</span>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Nama PengOrder</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Masukan Nama PengOrder" id="nama" autocomplete="off">
                  </div>
                </div>
                <span id="nnama" style="color:red;display:none;">Nama PengOrder Belum Diisi</span>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Status & Nopol</label>
                  <div class="col-sm-4">
                    <input type="text" class="form-control" placeholder="Kode C / G" id="cg" autocomplete="off">
                  </div>
                  <div class="col-sm-6">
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
                </div>
                <span id="nnopol" style="color:red;display:none;">Status & Nopol Belum Diisi</span>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Sopir & Kernet</label>
                  <div class="col-sm-5">
                    <input type="text" class="form-control" placeholder="Nama Supir" id="supir" autocomplete="off">
                  </div>
                  <div class="col-sm-5">
                    <input type="text" class="form-control" placeholder="Nama Kernet" id="kernet" autocomplete="off">
                  </div>
                </div>
                <span id="nsupir" style="color:red;display:none;">Supir & Kernet Belum Diisi</span>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Rute Muatan</label>
                  <div class="col-sm-10">
                    <select class="form-control" id="tujuan">
                      <option value="">Pilih Kota Tujuan Muatan</option>
                    <?php
                    $sql ="SELECT * FROM tbl_kota ORDER BY namakota ASC";
                    $kota = $db->query($sql);                  
                    while($row = $kota->fetchArray(SQLITE3_ASSOC) ) {
                    ?>
                      <option value="<?php echo"$row[namakota]"; ?>"><?php echo"$row[namakota]"; ?></option>
                    <?php
                    }
                    ?>
                    </select>
                  </div>
                </div>
                <span id="ntujuan" style="color:red;display:none;">Rute Muatan Belum Diisi</span>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Masa Berlaku</label>
                  <div class="col-sm-10">
                    <input type="date" class="form-control" placeholder="Masukan Masa Berlaku" id="masa" autocomplete="off">
                  </div>
                </div>
                <span id="nmasa" style="color:red;display:none;">Masa Berlaku Belum Diisi</span>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label">Nominal</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Masukan Nominal" id="nominal" value="0" autocomplete="off">
                  </div>
                </div>
                <span id="nnominal" style="color:red;display:none;">Nominal Belum Diisi</span>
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

          <div class="modal fade" id="pulang" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Input Data Pulang</h4>
              <a href="#" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </a>
            </div>
            <div class="modal-body">
              <div class="datapulang"></div>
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

          <div class="modal fade" id="tt" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Form Tanda Terima</h4>
              <a href="#" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </a>
            </div>
            <div class="modal-body">
                  <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Pilih SP / Nopol</label>
                    <div class="col-sm-10">
                      <select class="form-control" id="spnopol">
                        <option value="">Pilih SP / Nopol</option>
                      <?php
                      $sql ="SELECT id_sj, no_sj, nopol FROM tbl_suratjalan ORDER BY masa_berlaku ASC";
                      $shipment = $db->query($sql);                  
                      while($row = $shipment->fetchArray(SQLITE3_ASSOC) ) {
                      ?>
                        <option value="<?php echo"$row[id_sj]"; ?>"><?php echo"$row[no_sj] | $row[nopol]"; ?></option>
                      <?php
                      }
                      ?>
                      </select>
                    </div>
                  </div>
                </div>
                <span id="notif" style="color:red;display:none;">shipment Belum Dipilih</span>
                <div class="col-sm-10" id="getdata"></div>
                <div class="modal-footer">
                  <span id="animasixy" style="display:none;"><img src="animasi.gif" width="50px"/></span>
                  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                  <button type="submit" class="btn btn-primary" id="buatkan">Buatkan</button>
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
  $(document).ready(function() {
    function rubah(angka){
      var reverse = angka.toString().split('').reverse().join(''),
      ribuan = reverse.match(/\d{1,3}/g);
      ribuan = ribuan.join('.').split('').reverse().join('');
      return ribuan;
    }
    var rupiah = document.getElementById('nominal');
    rupiah.addEventListener('keyup', function(e){	
      var rp = rupiah.value;	
      rupiah.value = formatRupiah(this.value, 'Rp. ');
    });
    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix){
      var number_string = angka.replace(/[^,\d]/g, '').toString(),
      split   		= number_string.split(','),
      sisa     		= split[0].length % 3,
      rupiah     		= split[0].substr(0, sisa),
      ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if(ribuan){
        separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
      }

      rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
      return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }
  });
  $("#pesan").fadeOut(5000);
  $('#datatabel').DataTable();    
  $("#buat").click(function(){
    $("#tambah").modal("show");
  })
  $("#simpan").click(function(){
    var kode = $("#kode").val();
    var nama = $("#nama").val();
    var cg = $("#cg").val();
    var nopol = $("#nopol").val();
    var supir = $("#supir").val();
    var kernet = $("#kernet").val();
    var tujuan = $("#tujuan").val();
    var masa = $("#masa").val();
    var nominal = $("#nominal").val();
    if(kode.length==""){
      $("#nkode").show();
      $("#nkode").fadeOut(3000);
      $("#kode").focus();
    }else if(nama.length==""){
      $("#nnama").show();
      $("#nnama").fadeOut(3000);
      $("#nama").focus();
    }else if(cg.length==""){
      $("#nnopol").show();
      $("#nnopol").fadeOut(3000);
      $("#cg").focus();
    }else if(nopol.length==""){
      $("#nnopol").show();
      $("#nnopol").fadeOut(3000);
      $("#nopol").focus();
    }else if(supir.length==""){
      $("#nsupir").show();
      $("#nsupir").fadeOut(3000);
      $("#supir").focus();
    }else if(tujuan.length==""){
      $("#ntujuan").show();
      $("#ntujuan").fadeOut(3000);
      $("#tujuan").focus();
    }else if(masa.length==""){
      $("#nmasa").show();
      $("#nmasa").fadeOut(3000);
      $("#masa").focus();
    }else if(nominal.length==""){
      $("#nnominal").show();
      $("#nnominal").fadeOut(3000);
      $("#nominal").focus();
    }else{
      $("#simpan").prop("disabled",true);
      $("#animasi").show();
      $.ajax({
        url : "crud_suratjalan.php",
        method : "POST",
        data : {
          "kode":kode,
          "nama":nama,
          "nama":nama,			
          "cg":cg,
          "nopol":nopol,
          "supir":supir,
          "kernet":kernet,
          "tujuan":tujuan,	
          "masa":masa,
          "nominal":nominal,
          "status":"simpan"
        },
        success: function(data){
          window.location = "suratjalan.php"		
        }
      });
    }
  })  
  $('#pulang').on('show.bs.modal', function (e) {
    var rowid = $(e.relatedTarget).data('id');
      $.ajax({
        url : "suratpulang.php",
        method : "POST",
        data : {"id":rowid},
        success: function(data){
          $(".datapulang").html(data);		
        }
      })
  })
  $('#edit').on('show.bs.modal', function (e) {
    var rowid = $(e.relatedTarget).data('id');
      $.ajax({
        url : "suratjalanedit.php",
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
        url : "surathapus.php",
        method : "POST",
        data : {"id":rowid},
        success: function(data){
          $(".datahapus").html(data);		
        }
      })
  })
  $("#buattt").click(function(){
    $("#tt").modal("show");
  })
  $("#spnopol").change(function(){
    var shipment = $("#spnopol").val();
    $.ajax({
      url : "armadakembaliget.php",
      method : "POST",
      data : {"shipment":shipment},
      success: function(data){
        $('#getdata').html(data);
      },
    })    
  });
  $("#buatkan").click(function(){
    var spnopol = $("#spnopol").val();
    if(spnopol.length==""){
      $("#notif").show();
      $("#notif").fadeOut(3000);
      $("#spnopol").focus();
    }else{
      $("#buatkan").prop("disabled",true);
      $("#animasixy").show();
      $.ajax({
        url : "crud_suratjalan.php",
        method : "POST",
        data : {
          "spnopol":spnopol,
          "status":"tt"
        },
        success: function(data){
          window.location = "suratjalan.php"		
        }
      });
    }
  })   
  </script>
</body>

</html>