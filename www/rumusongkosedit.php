<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
    require_once('koneksi.php');
    $sql ="SELECT * FROM tbl_ongkos WHERE id_ongkos='$_POST[id]'";
    $ret = $db->query($sql);                  
    $rows = $ret->fetchArray(SQLITE3_ASSOC);    
?>
<hr>
<input type="hidden" value="<?php echo"$_POST[id]"; ?>" id="id" autocomplete="off">
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">Mitra</label>
  <div class="col-sm-10">
    <select class="form-control" id="mitrax">
        <option value="">Pilih Mitra</option>
        <?php
        $sql ="SELECT * FROM tbl_mitra ORDER BY mitra ASC";
        $kota = $db->query($sql);                  
        while($row = $kota->fetchArray(SQLITE3_ASSOC) ) {
        ?>
          <option value="<?php echo"$row[idmitra]"; ?>"<?php if($rows['id_mitra']==$row['idmitra']){ echo"selected"; } ?>><?php echo"$row[mitra]"; ?></option>
        <?php
        }
        ?>
    </select>
  </div>
</div>
<span id="nmitrax" style="color:red;display:none;">Form Mitra Belum Diisi</span>
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">Kota Rute</label>
  <div class="col-sm-10">
    <select class="form-control" id="rutex">
        <option value="">Pilih Kota Rute</option>
        <?php
        $sql ="SELECT * FROM tbl_kotarute ORDER BY namakota ASC";
        $kota = $db->query($sql);                  
        while($row = $kota->fetchArray(SQLITE3_ASSOC) ) {
        ?>
          <option value="<?php echo"$row[idkota]"; ?>"<?php if($rows['id_rute']==$row['idkota']){ echo"selected"; } ?>><?php echo"$row[namakota]"; ?></option>
        <?php
        }
        ?>
    </select>
  </div>
</div>                
<span id="nrutex" style="color:red;display:none;">Form Kota Rute Belum Diisi</span>
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">Kalikan Tonase</label>
  <div class="col-sm-10">
    <select class="form-control" id="tonx">
      <option value="">Pilih Tonase</option>
      <option value="1" <?php if($rows['tonase']==1){ echo"selected"; } ?>>Iya Tonase Dikalikan</option>
      <option value="0" <?php if($rows['tonase']==0){ echo"selected"; } ?>>Tidak, Tonase Tidak Dikalikan</option>
    </select>
  </div>
</div>                
<span id="ntonx" style="color:red;display:none;">Form Tonase Belum Dipilih</span>
<span>Pilih Iya Tonase Dikalikan, Jika memang Tonasenya Dikalikan..!</span></br>
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">Nilai</label>
  <div class="col-sm-10">
    <input type="text" class="form-control" placeholder="Nilai Rupiah atau Nilai Perkaliannya" id="nilaix" value="<?php echo"$rows[nilai]"; ?>" autocomplete="off">
  </div>
</div>
<span id="nnilaix" style="color:red;display:none;">Masa Rupiah Belum Diisi</span> 
<div class="modal-footer">
  <span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
  <button type="submit" class="btn btn-primary" id="ubah">Ubah</button>
</div>  
<script type="text/javascript">
  $("#ubah").click(function(){
    var id = $("#id").val();
    var mitra = $("#mitrax").val();
    var rute = $("#rutex").val();
    var ton = $("#tonx").val();
    var nilai = $("#nilaix").val();
    if(mitra.length==""){
      $("#nmitrax").show();
      $("#nmitrax").fadeOut(3000);
      $("#mitrax").focus();
    }else if(rute.length==""){
      $("#nrutex").show();
      $("#nrutex").fadeOut(3000);
      $("#rutex").focus();
    }else if(ton.length==""){
      $("#ntonx").show();
      $("#ntonx").fadeOut(3000);
      $("#tonx").focus();
    }else if(nilai.length==""){
      $("#nnilaix").show();
      $("#nnilaix").fadeOut(3000);
      $("#nilaix").focus();
    }else{
      $("#simpan").prop("disabled",true);
      $("#animasi").show();
      $.ajax({
        url : "crud_rumusongkos.php",
        method : "POST",
        data : {
          "id":id,
          "mitra":mitra,
          "rute":rute,
          "ton":ton,
          "nilai":nilai,
          "status":"update"
        },
        success: function(data){
          window.location = "rumusongkos.php"		
        }
      });
    }
  })
  </script>