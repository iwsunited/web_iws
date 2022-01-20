<!DOCTYPE html>
<html lang="in">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Import Excel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
      <div class="container">
        <a class="navbar-brand" href="#"></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item">
              <a class="nav-link" href="<?= site_url('import') ?>"><i class="fa fa-users"></i>Data Mutasi</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= site_url('import/create') ?>"><i class="fa fa-upload"></i>Upload File</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <div class="container mt-3">
      <div class="row justify-content-center">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              Data Mutasi
            </div>
            <div class="card-body">
              <?= $this->session->flashdata('message');?>
              <a href="<?= site_url('import/create') ?>" class="btn btn-primary mb-3">Import</a>
              <a href="<?= site_url('import/truncate') ?>" class="btn btn-primary mb-3">Delete All</a>
              <table class="table table-bordered table-striped">
                <tr>
                  <th>NO</th>
                  <th>Post Date</th>
                  <th>Branch</th>
                  <th>Jurnal</th>
                  <th>Desc</th>
                  <th>Amount</th>
                  <th>Debit/Credit</th>
                  <th>Balance</th>
                </tr>
                <?php if (count($mutasi) > 0) {
                foreach ($mutasi as $row): ?>
                <tr>
                  <td><?= $row->id ?></td>
                  <td><?= $row->post_date ?></td>
                  <td><?= $row->branch ?></td>
                  <td><?= $row->jurnal ?></td>
                  <td><?= $row->desc ?></td>
                  <td><?= uang($row->amount) ?></td>
                  <td><?= $row->d_c ?></td>
                  <td><?= uang($row->balance) ?></td>
                </tr>
                <?php endforeach ?>
                <?php }else{ ?>
                <tr>
                  <td colspan="8" class="text-center">Tidak ada data</td>
                </tr>
                <?php } ?>
                
              </table>
            </div>
            <div class="card-footer">
              Page
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>