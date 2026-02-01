<?php
session_start();
require_once('koneksi.php');
if($_POST['status']=="shipment"){
?>
<select class="form-control" id="shipment">
    <option value="">Pilih No Shipment</option>
  <?php
  $sql ="SELECT id_sj, shipment FROM tbl_suratjalan WHERE jenismuatan='$_POST[mitra]' AND id_sj NOT IN(SELECT idsj FROM tbl_tagihan)";
  $cek = $db->query($sql);
  $cek = $cek->fetchArray(SQLITE3_ASSOC);
  if($cek['id_sj']!=""){
  ?>
    <option value="semua">Pilih Semua</option>
    <?php
  }
    $sql ="SELECT id_sj, shipment FROM tbl_suratjalan WHERE jenismuatan='$_POST[mitra]' AND id_sj NOT IN(SELECT idsj FROM tbl_tagihan)";
    $mitra = $db->query($sql);                  
    while($row = $mitra->fetchArray(SQLITE3_ASSOC) ) {
    ?>
    <option value="<?php echo"$row[id_sj]"; ?>"><?php echo"$row[shipment]"; ?></option>
    <?php
    }
    ?>
</select>
<?php
}else if($_POST['status']=="simpan"){

    $id = $_POST["idsj"];
    $kode = $_POST["kode"];    
    if($id=="semua"){
      $sql ="SELECT id_sj, shipment FROM tbl_suratjalan WHERE jenismuatan='$_POST[mitra]' AND id_sj NOT IN(SELECT idsj FROM tbl_tagihan)";
      $mitra = $db->query($sql);                  
      while($row = $mitra->fetchArray(SQLITE3_ASSOC) ) {
        $sql ="SELECT idsj FROM tbl_tagihan WHERE idsj='$row[id_sj]'";
        $cek = $db->query($sql);
        $cek = $cek->fetchArray(SQLITE3_ASSOC);
        if($cek['idsj']==""){
          $sql = "INSERT INTO tbl_tagihan(idsj, kode)VALUES('$row[id_sj]', '$kode')";
          $db->exec($sql);
          echo"hh";
        }        
      }
    }else{
      $sql ="SELECT idsj FROM tbl_tagihan WHERE idsj='$id'";
      $cek = $db->query($sql);
      $cek = $cek->fetchArray(SQLITE3_ASSOC);
      if($cek['idsj']==""){
        $sql = "INSERT INTO tbl_tagihan(idsj, kode)VALUES('$id', '$kode')";
        $db->exec($sql);
      }      
    }    
}else if($_POST['status']=="hapus"){

  $id = $_POST["id"];
  $sql = "DELETE FROM tbl_tagihan WHERE idtagihan='$id'";
  $cek = $db->exec($sql);
}else{
?>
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
  $sql ="SELECT id_sj, nopol, shipment, tgl_kirim, rutepulang, idtagihan FROM tbl_suratjalan AS s JOIN tbl_tagihan AS t ON s.id_sj=t.idsj WHERE t.kode='$_POST[kode]' ORDER BY id_sj ASC";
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
  </tbody>
</table>
<?php
}
?>
  <script type="text/javascript">
  $("#shipment").change(function(){
    var mitra = $("#mitra").val();
    var kode = $("#kode").val();
    var idsj = $("#shipment").val();
    $.ajax({
        url : "tagihanget.php",
        method : "POST",
        data : {
          "mitra":mitra,
          "kode":kode,
          "idsj":idsj,         
          "status":"simpan"
        },
        success: function(data){
            $.ajax({
              url : "tagihanget.php",
              method : "POST",
              data : {
                "mitra":mitra,
                "status":"shipment"
              },
              success: function(data){
                $("#datashipment").html(data);
              }
            });             
            $.ajax({
              url : "tagihanget.php",
              method : "POST",
              data : {
                "kode":kode,
                "status":"tampil"
              },
              success: function(data){
                  $("#datatagihan").html(data);	
              }
            }); 
        }
      });    
  })
  $(".hapus").click(function(){
    var id = $(this).attr("data-id");
    var mitra = $("#mitra").val();
    var kode = $("#kode").val();
    $.ajax({
        url : "tagihanget.php",
        method : "POST",
        data : {
          "id":id,
          "status":"hapus"
        },
        success: function(data){
          $.ajax({
              url : "tagihanget.php",
              method : "POST",
              data : {
                "mitra":mitra,
                "status":"shipment"
              },
              success: function(data){
                $("#datashipment").html(data);
              }
            });             
            $.ajax({
              url : "tagihanget.php",
              method : "POST",
              data : {
                "kode":kode,
                "status":"tampil"
              },
              success: function(data){
                  $("#datatagihan").html(data);	
              }
            }); 	
        }
      });    
  })
  </script>