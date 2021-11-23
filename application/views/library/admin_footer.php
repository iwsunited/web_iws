
<!-- <link rel="stylesheet" href="<?=base_url('assets/datatable_manual/')?>jquery.dataTables.css" /> -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" />
<link rel="stylesheet" href="<?=base_url('assets/datatable_manual/')?>select.dataTables.css" />
<script type="text/javascript" src="<?=base_url('assets/datatable_manual/')?>pdfmake.min.js"></script>
<script type="text/javascript" src="<?=base_url('assets/datatable_manual/')?>vfs_fonts.js"></script>
<script type="text/javascript" src="<?=base_url('assets/datatable_manual/')?>datatables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/datetime/1.0.3/js/dataTables.dateTime.min.js"></script>

<script type="text/javascript">
	function hapus_data(id, from){
    csrf_data = "<?=$this->security->get_csrf_hash()?>";
    Swal.fire({
      title: 'Hapus Data ?',
      text: "",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya',
      cancelButtonText: 'Tidak'
    }).then((result) => {
      if (result.value) {
        $('body').loading();
        $.ajax({
          url: '<?=base_url('admindata/hapus_data')?>',
          type: 'post',
          dataType: 'json',
          data: {id,from,csrf_data},
        })
        .done(function(data) {
          $('input[name=csrf_data]').val( data.csrf_data ); 
          Swal.fire({
            title: data.heading,
            html: data.message,
            icon: data.type,
            position: 'top-end',
            showConfirmButton: false,
            timer: 1500
          }).then(function(){
            if (data.status){$('#data_table').DataTable().ajax.reload(null, false);}
          });
          
        })
        .always(function() {
          $('body').loading('stop');
        });  
      }
    })
  }

  function blacklist(id='', user='', mode='black'){
    text =  (mode == 'unblack')? 'Hilangkan ' : '';
    Swal.fire({
      title: text + 'Blacklist User '+user+' ?',
      text: "",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya',
      cancelButtonText: 'Tidak'
    }).then((result) => {
      if (result.value) {
        $('body').loading();
        $.ajax({
          url: '<?=base_url('admindata/blacklist')?>',
          type: 'post',
          dataType: 'json',
          data: {id,mode},
        })
        .done(function(data) { 
          Swal.fire({
            title: data.heading,
            html: data.message,
            icon: data.type,
            position: 'top-end',
            showConfirmButton: false,
            timer: 1500
          }).then(function(){
            if (data.status){$('#data_table').DataTable().ajax.reload(null, false);}
          });
          
        })
        .always(function() {
          $('body').loading('stop');
        });  
      }
    })
  }

  function blokir_sementara(id, user, mode='black'){
    text =  (mode == 'unblack')? 'Hilangkan ' : '';
    Swal.fire({
      title: text + 'Blokir Sementara User '+user+' ?',
      text: "",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya',
      cancelButtonText: 'Tidak'
    }).then((result) => {
      if (result.value) {
        $('body').loading();
        $.ajax({
          url: '<?=base_url('admindata/blokir')?>',
          type: 'post',
          dataType: 'json',
          data: {id,mode},
        })
        .done(function(data) { 
          Swal.fire({
            title: data.heading,
            html: data.message,
            icon: data.type,
            position: 'top-end',
            showConfirmButton: false,
            timer: 1500
          }).then(function(){
            if (data.status){$('#data_table').DataTable().ajax.reload(null, false);}
          });
          
        })
        .always(function() {
          $('body').loading('stop');
        });  
      }
    })
  }
</script>	