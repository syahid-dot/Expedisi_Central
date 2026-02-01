<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
    require_once('koneksi.php');
    $sql ="SELECT * FROM tbl_suratjalan WHERE id_sj='$_POST[id]'";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);    
?>
<hr>
    <input type="hidden" value="<?php echo"$_POST[id]"; ?>" id="id" autocomplete="off">
    <input type="hidden" value="<?php echo"$row[id_saldo]"; ?>" id="idsaldo" autocomplete="off">
    <div class="modal-body">
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Kode Order</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" placeholder="Masukan Kode Order" id="kodex" value="<?php echo"$row[kode_order]"; ?>" autocomplete="off">
      </div>
    </div>
    <span id="nkodex" style="color:red;display:none;">Kode Order Belum Diisi</span>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Nama PengOrder</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" placeholder="Masukan Nama PengOrder" id="namax" value="<?php echo"$row[pengorder]"; ?>" autocomplete="off">
      </div>
    </div>
    <span id="nnamax" style="color:red;display:none;">Nama PengOrder Belum Diisi</span>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Status & Nopol</label>
      <div class="col-sm-4">
        <input type="text" class="form-control" placeholder="Kode C / G" id="cgx" value="<?php echo"$row[status_armada]"; ?>" autocomplete="off">
      </div>
      <div class="col-sm-6">
        <select class="form-control" id="nopolx">
          <option value="">Pilih Nopol Truck</option>
        <?php
        $sql ="SELECT * FROM tbl_nopol ORDER BY nopolx ASC";
        $nopol = $db->query($sql);                  
        while($rows = $nopol->fetchArray(SQLITE3_ASSOC) ) {
        ?>
          <option value="<?php echo"$rows[nopolx]"; ?>"<?php if($rows['nopolx']==$row['nopol']){ echo"selected"; } ?>><?php echo"$rows[nopolx]"; ?></option>
        <?php
        }
        ?>
        </select>
      </div>
    </div>
    <span id="nnopolx" style="color:red;display:none;">Status & Nopol Belum Diisi</span>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Sopir & Kernet</label>
      <div class="col-sm-5">
        <input type="text" class="form-control" placeholder="Nama Supir" id="supirx" value="<?php echo"$row[supir]"; ?>" autocomplete="off">
      </div>
      <div class="col-sm-5">
        <input type="text" class="form-control" placeholder="Nama Kernet" id="kernetx" value="<?php echo"$row[kernet]"; ?>" autocomplete="off">
      </div>
    </div>
    <span id="nsupirx" style="color:red;display:none;">Supir & Kernet Belum Diisi</span>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Rute Muatan</label>
      <div class="col-sm-10">
        <select class="form-control" id="tujuanx">
          <option value="">Pilih Kota Tujuan Muatan</option>
        <?php
        $sql ="SELECT * FROM tbl_kota ORDER BY namakota ASC";
        $kota = $db->query($sql);                  
        while($rows = $kota->fetchArray(SQLITE3_ASSOC) ) {
        ?>
          <option value="<?php echo"$rows[namakota]"; ?>"<?php if($rows['namakota']==$row['rutetujuan']){ echo"selected"; } ?>><?php echo"$rows[namakota]"; ?></option>
        <?php
        }
        ?>
        </select>
      </div>
    </div>
    <span id="ntujuanx" style="color:red;display:none;">Rute Muatan Belum Diisi</span>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Masa Berlaku</label>
      <div class="col-sm-10">
        <input type="date" class="form-control" placeholder="Masukan Masa Berlaku" id="masax" value="<?php echo"$row[masa_berlaku]"; ?>" autocomplete="off">
      </div>
    </div>
    <span id="nmasax" style="color:red;display:none;">Masa Berlaku Belum Diisi</span>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Nominal</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" placeholder="Masukan Nominal" id="nominalx" value="<?php echo"$row[uang_berangkat]"; ?>" autocomplete="off">
      </div>
    </div>
    <span id="nnominalx" style="color:red;display:none;">Nominal Belum Diisi</span>
  </div>    
<div class="modal-footer">
  <span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
  <button type="submit" class="btn btn-primary" id="ubah">Ubah</button>
</div>  
<script type="text/javascript">
  $(document).ready(function() {
    function rubah(angka){
      var reverse = angka.toString().split('').reverse().join(''),
      ribuan = reverse.match(/\d{1,3}/g);
      ribuan = ribuan.join('.').split('').reverse().join('');
      return ribuan;
    }
    var rupiah = document.getElementById('nominalx');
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
  $("#ubah").click(function(){
    var id = $("#id").val();
    var saldo = $("#idsaldo").val();
    var kode = $("#kodex").val();
    var nama = $("#namax").val();
    var cg = $("#cgx").val();
    var nopol = $("#nopolx").val();
    var supir = $("#supirx").val();
    var kernet = $("#kernetx").val();
    var tujuan = $("#tujuanx").val();
    var masa = $("#masax").val();
    var nominal = $("#nominalx").val();
    if(kode.length==""){
      $("#nkodex").show();
      $("#nkodex").fadeOut(3000);
      $("#kodex").focus();
    }else if(nama.length==""){
      $("#nnamax").show();
      $("#nnamax").fadeOut(3000);
      $("#namax").focus();
    }else if(cg.length==""){
      $("#nnopolx").show();
      $("#nnopolx").fadeOut(3000);
      $("#cgx").focus();
    }else if(nopol.length==""){
      $("#nnopolx").show();
      $("#nnopolx").fadeOut(3000);
      $("#nopolx").focus();
    }else if(supir.length==""){
      $("#nsupirx").show();
      $("#nsupirx").fadeOut(3000);
      $("#supirx").focus();
    }else if(tujuan.length==""){
      $("#ntujuanx").show();
      $("#ntujuanx").fadeOut(3000);
      $("#tujuanx").focus();
    }else if(masa.length==""){
      $("#nmasax").show();
      $("#nmasax").fadeOut(3000);
      $("#masax").focus();
    }else if(nominal.length==""){
      $("#nnominalx").show();
      $("#nnominalx").fadeOut(3000);
      $("#nominalx").focus();
    }else{
      $("#ubah").prop("disabled",true);
      $("#animasix").show();
      $.ajax({
        url : "crud_suratjalan.php",
        method : "POST",
        data : {
          "id":id,
          "ids":saldo,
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
          "status":"update"
        },
        success: function(data){
          window.location = "suratjalan.php"		
        }
      });
    }
  })
  </script>