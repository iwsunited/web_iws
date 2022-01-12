  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.css')?>">
  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.date.css')?>">
  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.time.css')?>">

  <div class="page-breadcrumb">
    <div class="row">
      <div class="col-5 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-credit-card"></i> BONUS HARIAN LAMA</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Bonus</a></li>
              <li class="breadcrumb-item active" aria-current="page">Bonus Harian Lama</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
    
  <div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
        <div class="card">
          <div class="card-body">
          Filter 
          <?php echo form_open('', array('id' => 'the_form','class' => 'form-inline mb-2'), null); ?> 
              <div class="form-group">
                  <input type="text" name="pin" id="pin" class="form-control" placeholder="By PIN">
              </div>
              &nbsp;<i class="mdi mdi-minus"></i>&nbsp;
              <div class="form-group">
                <select id="status" class="form-control" name="status">
                  <option value="">Semua</option> 
                  <option value="1">Terkirim</option>
                  <option value="2" selected="">Pending</option>
                  <option value="3">Arsip</option>
                </select>
              </div>
          <?= form_close(); ?>
          <div class="table-responsive ">
            <table id="data_table" class="display" style="width:100%">
              <thead>
                <tr> 
                  <th width="2%">SELECT</th> 
                  <th width="10%">ID</th> 
                  <th width="15%">DATA MEMBER</th> 
                  <th width="15%">NAMA BONUS</th> 
                  <th width="25%">TANGGAL DIDAPAT </th>
                  <th width="24%">JUMLAH</th> 
                  <th width="24%">STATUS</th> 
                </tr>
              </thead>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript">

    var table;
    $(document).ready(function() {
      //datatables
      status = '2';
      table = $('#data_table').DataTable({ 
          "processing": true, 
          "serverSide": true, 
          "order": [[4, 'desc']], 
          "orderMulti": false,
          "ajax": {
              "url": "<?=base_url('admintable/get_bonus_harian_old')?>",
              "type": "GET",
              "data": function(data){
                data.pin = $('#pin').val();
                data.status = status;
              }
          },
          "columnDefs": [ 
            {
              "orderable": false,
              "className": 'select-checkbox',
              "targets":   0
            },
            {
              "orderable": false,
              "targets":   [1,2,6]
            }
          ],
          "select": {
              "style":    'form-control os',
              "selector": 'td:first-child',
          },
          "bFilter": true,
          "dom": 'lBrtip', //lBfrtip
          "buttons": [
            { 
              "extend": 'selectAll',
              "text": 'Tandai Semua',
              "className": 'btn btn-success float-left ml-1',
            },{ 
              "extend": 'selectNone',
               "text": 'Hilangkan Tanda',
              "className": 'btn btn-success float-left ml-1',
            },{ 
              "extend": 'selected',
              "text": 'Antrikan Bonus',
              "className": 'btn btn-danger float-left ml-1',
              action: function ( e, dt, button, config ) {
                $('body').loading();
                selectedIds = dt.rows( { selected: true } ).data().pluck(0).toArray();
                $.ajax({
                  url: '<?=base_url('admindata/antrikan_bonus_lama')?>',
                  type: 'get',
                  dataType: 'json',
                  data: {selectedIds,mode:'done'},
                })
                .done(function(data) {
                  Swal.fire({
                    title: data.heading,
                    html: data.message,
                    icon: data.type
                  }).then(function(){
                    if (data.status){$('#data_table').DataTable().ajax.reload(null, false);}
                  }); 
                })
                .always(function() {
                  $('body').loading('stop');
                });  
              }
            },{
              "text": '<i class="fa fa-retweet" title="Reload"></i>',
              "className": 'btn btn-success float-right ml-1',
              "action": function ( e, dt, node, config ) {
                $('#data_table').DataTable().ajax.reload();  
              }
            }
          ],
            
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#the_form').submit(function(event) {
      event.preventDefault();
      status = $('#status').val();
      $('#data_table').DataTable().ajax.reload(); 
    });

    $('#pin, #status').change( function(event) {
        status = $('#status').val();
        $('#data_table').DataTable().ajax.reload();  
    } );

    });
  </script>