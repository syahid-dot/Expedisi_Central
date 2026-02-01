<?php
require_once('koneksi.php');
/**header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=data.csv');
$output = fopen("php://output", "w");
fputcsv($output, array('id_sj',	'no_sj',	'tanggal',	'kode_order',	'pengorder',	'status_armada',	'nopol',	'supir',	'kernet',	'rutetujuan',	'masa_berlaku',	'uang_berangkat',	'tgl_pulang',	'jenismuatan',	'isimuatan',	'shipment',	'berat',	'no_rekap',	'tgl_kirim',	'rutepulang',	'uang_pulang'));
$sql = "SELECT * FROM tbl_suratjalan";
$query = mysqli_query($db,$sql) or die (mysqli_error($konek));
while($data = mysqli_fetch_assoc($query)){
  fputcsv($output, $data);
}
fclose($output);**/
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
    <div
      class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a href="#" class="text-nowrap logo-img text-center d-block py-3 w-100">
                  <img src="assets/images/logos/dark-logo.svg" width="180" alt="">
                </a>
                <p class="text-center">Silahkan Login</p>
                <p class="text-center" style="color:red; font-size:16px;" id="notif"></p>
                <form>
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Username</label>
                    <input type="text" class="form-control" id="user" aria-describedby="emailHelp">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" class="form-control" id="pass">
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox" value="" id="flexCheckChecked" checked>
                      <label class="form-check-label text-dark" for="flexCheckChecked">
                        Remeber this Device
                      </label>
                    </div>
                  </div>
                  <a href="#" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2" id="login">LOGIN</a> 
                  <?php
                  $tgl = date("d");
                  if($tgl < 6){
                  ?>          
                  <a href="backupexcel.php" class="btn btn-danger w-100 py-8 fs-4 mb-4 rounded-2" id="backup">BACKUP</a>
                  **Notif ini Akan Muncul Selama 5 Hari
                  <?php } ?>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script type="text/javascript">
  $("#login").click(function(){
    var user = $("#user").val();
    var pass = $("#pass").val();
    if(user.length==""){
      $("#notif").html("Username Belum Terisi");
      $("#user").focus();
    }else if(pass.length==""){
      $("#notif").html("Password Belum Terisi");
      $("#pass").focus();
    }else{
      $("#animasi").show();
      $.ajax({
        url : "login.php",
        method : "POST",
        data : {
          "user":user,
          "pass":pass
        },
        success: function(data){
          if(data=='sukses'){
            window.location = "home.php"		
          }else{
            $("#notif").html(data);
          }
        }
      });
    }
  })  
  </script>
</body>

</html>