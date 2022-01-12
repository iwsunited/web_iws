<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-lock"></i> MANAJEMEN HAK AKSES</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Manajemen Hak Akses</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body table-responsive">
        <table class="table table-hover" id='data_table' data-url="<?=base_url('admintable/all_hakakses')?>">
          <thead>
            <tr>
              <th>No</th>
              <th>Status</th>
              <th>Nama</th>
              <th>Created</th>
              <th>Updated</th>
              <th>Opsi</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  var table;
  $(document).ready(function() {
    //datatables

    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "orderMulti": false,
        "order": [[4, 'desc']], 
        "ajax": {
            "url": $('#data_table').data('url'),
            "type": "GET",
        },
        "columnDefs": [{ 
            "targets": [ 5 ], 
            "orderable": false, 
            "searchable": false,
        }],
        "bFilter": true,
        "dom": 'lBfrtip', //lBfrtip
        "buttons": [
          {
            "text": '<i class="fa fa-retweet" title="Reload"></i>',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
              $('#data_table').DataTable().ajax.reload();  
            }
          },{
            "extend": 'print',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5 ]
            }
          },
          {
            "extend": 'excel',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5 ]
            }
          },{
            "extend": 'copy',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5 ]
            }
          },{
            "extend": 'pdf',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5 ]
            }
          },
          <?php if ($this->accessmodel->CheckHakAccess('insert')){ ?>
          {
            "text": '<i class="fa fa-plus"> Add',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
              Swal.fire({
                title: 'Tambah Hak Akses Baru',
                input: 'text',
                inputAttributes: {
                  autocapitalize: 'off'
                },
                showCancelButton: true,
                showLoaderOnConfirm: true,
                preConfirm: (access_name) => {
                  $.ajax({
                    url: '<?=base_url('admindata/insert_hak_akses') ?>',
                    type: 'get',
                    dataType: 'json',
                    data: {access_name},
                  })
                  .done(function(result) {
                    $('#data_table').DataTable().ajax.reload(null, false);
                    
                  })
                },
                allowOutsideClick: () => !Swal.isLoading()
              }); 
            }
          }
          <?php } ?>

        ],
          
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );


  });
  
</script>