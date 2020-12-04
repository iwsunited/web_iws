<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">


<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-flash-1.6.1/b-html5-1.6.1/b-print-1.6.1/datatables.min.js"></script>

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
            if (data.status){$('#data_table').DataTable().ajax.reload();}
          });
          
        })
        .always(function() {
          $('body').loading('stop');
        });  
      }
    })
  }
</script>	