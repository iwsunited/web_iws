<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-liquid-spot"></i> LAPORAN PIN POSTING</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Laporan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pin Posting</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
<!-- End #header-sec --> 
<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          Filter Tanggal 
          <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
          <div class="form-group">
            <label for="bv" class="form-control">Bv</label>
            <select name="bv" id="bv" class="form-control">
              <?=(get('bv') != '')? 'selected' : ''; ?>
              <option value="" selected>Semua</option>
              <option value="2000" <?=(get('bv') == '2000')? 'selected' : ''; ?>>2000</option>
              <option value="1000" <?=(get('bv') == '1000')? 'selected' : ''; ?>>1000</option>
            </select>
          </div>
          <div class="form-group">
            <label for="sale" class="form-control">Sale</label>
            <select name="sale" id="sale" class="form-control">
              <option value="" selected>Semua</option>
              <option value="new"<?=(get('sale') == 'new')? 'selected' : ''; ?>>Posting</option>
              <option value="ro"<?=(get('sale') == 'ro')? 'selected' : ''; ?>>Repeat Order</option>
            </select>
          </div>
          <div class="form-group">
            <label for="tahun" class="form-control">Tahun</label>
            <select name="tahun" id="tahun" class="form-control">
              <option value="2023" <?=(get('tahun') == '2023')? 'selected' : ''; ?>>2023</option>
              <option value="2022" <?=(get('tahun') == '2022')? 'selected' : ''; ?>>2022</option>
              <option value="2021" <?=(get('tahun') == '2021')? 'selected' : ''; ?>>2021</option>
            </select>
          </div>
          <div class="form-group">
            <label for="produk" class="form-control">Produk</label>
            <select name="produk" id="produk" class="form-control">
              <option value="" selected>Semua</option>
              <?php 
                $this->db->order_by('produk_status', 'asc');
                $get = $this->db->get('master_produk');
                foreach ($get->result() as $pro) {
                  $acv = (get('produk') == $pro->produk_id)? 'selected' : '';
                  $status = ($pro->produk_status == 'T')? ' - Aktif' : '';
                  echo '<option value="'.$pro->produk_id.'" '.$acv.'>'.$pro->produk_name.' '.$status.'</option>';
                }
              ?>
            </select>
          </div>
        <?php echo form_close(); ?> 
          <table class="table table-hover table-sm" id="data_table" >
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>01. Jan</th>
                <th>02. Feb</th>
                <th>03. Mar</th>
                <th>04. Apr</th>
                <th>05. Mei</th>
                <th>06. Jun</th>
                <th>07. Jul</th>
                <th>08. Ags</th>
                <th>09. Sep</th>
                <th>10. Okt</th>
                <th>11. Nov</th>
                <th>12. Des</th>
              </tr>
            </thead>
            <tbody>
              <?php 
                $this->db->select('date(sale_date) as sale_date, JSON_EXTRACT(convert(sale_datapembelian using utf8), "$**.id") as jj');
                $tahun = (get('tahun') != '')? get('tahun') : '2023';
                $this->db->where('year(sale_date)', $tahun);
                if (get('sale') != ''){
                  $sale = (get('sale') == 'new')? 'Aktivasi' : 'Repeat Order';
                  $this->db->where('sale_type', $sale);
                }
                if (get('bv') != ''){
                  $price = (get('bv') == '2000')? '2500000' : '1300000';
                  $this->db->where('sale_price', $price); 
                }
                $produk = '';
                if (get('produk') != ''){
                  $produk = get('produk');
                  $this->db->having('jj', '["'.$produk.'"]');
                }

                $this->db->where('sale_status', 'sukses');
                $this->db->order_by('date(sale_date)', 'asc');
                
                $sales=$this->db->get('master_sale');
                
                $tg11=0;$tg12=0;$tg13=0;$tg14=0;$tg15=0;$tg16=0;$tg17=0;$tg18=0;$tg19=0;$tg110=0;$tg111=0;$tg112=0;$tg113=0;$tg114=0;$tg115=0;$tg116=0;$tg117=0;$tg118=0;$tg119=0;$tg120=0;$tg121=0;$tg122=0;$tg123=0;$tg124=0;$tg125=0;$tg126=0;$tg127=0;$tg128=0;$tg129=0;$tg130=0;$tg131=0;$tg21=0;$tg22=0;$tg23=0;$tg24=0;$tg25=0;$tg26=0;$tg27=0;$tg28=0;$tg29=0;$tg210=0;$tg211=0;$tg212=0;$tg213=0;$tg214=0;$tg215=0;$tg216=0;$tg217=0;$tg218=0;$tg219=0;$tg220=0;$tg221=0;$tg222=0;$tg223=0;$tg224=0;$tg225=0;$tg226=0;$tg227=0;$tg228=0;$tg229=0;$tg230=0;$tg231=0;$tg31=0;$tg32=0;$tg33=0;$tg34=0;$tg35=0;$tg36=0;$tg37=0;$tg38=0;$tg39=0;$tg310=0;$tg311=0;$tg312=0;$tg313=0;$tg314=0;$tg315=0;$tg316=0;$tg317=0;$tg318=0;$tg319=0;$tg320=0;$tg321=0;$tg322=0;$tg323=0;$tg324=0;$tg325=0;$tg326=0;$tg327=0;$tg328=0;$tg329=0;$tg330=0;$tg331=0;$tg41=0;$tg42=0;$tg43=0;$tg44=0;$tg45=0;$tg46=0;$tg47=0;$tg48=0;$tg49=0;$tg410=0;$tg411=0;$tg412=0;$tg413=0;$tg414=0;$tg415=0;$tg416=0;$tg417=0;$tg418=0;$tg419=0;$tg420=0;$tg421=0;$tg422=0;$tg423=0;$tg424=0;$tg425=0;$tg426=0;$tg427=0;$tg428=0;$tg429=0;$tg430=0;$tg431=0;$tg51=0;$tg52=0;$tg53=0;$tg54=0;$tg55=0;$tg56=0;$tg57=0;$tg58=0;$tg59=0;$tg510=0;$tg511=0;$tg512=0;$tg513=0;$tg514=0;$tg515=0;$tg516=0;$tg517=0;$tg518=0;$tg519=0;$tg520=0;$tg521=0;$tg522=0;$tg523=0;$tg524=0;$tg525=0;$tg526=0;$tg527=0;$tg528=0;$tg529=0;$tg530=0;$tg531=0;$tg61=0;$tg62=0;$tg63=0;$tg64=0;$tg65=0;$tg66=0;$tg67=0;$tg68=0;$tg69=0;$tg610=0;$tg611=0;$tg612=0;$tg613=0;$tg614=0;$tg615=0;$tg616=0;$tg617=0;$tg618=0;$tg619=0;$tg620=0;$tg621=0;$tg622=0;$tg623=0;$tg624=0;$tg625=0;$tg626=0;$tg627=0;$tg628=0;$tg629=0;$tg630=0;$tg631=0;$tg71=0;$tg72=0;$tg73=0;$tg74=0;$tg75=0;$tg76=0;$tg77=0;$tg78=0;$tg79=0;$tg710=0;$tg711=0;$tg712=0;$tg713=0;$tg714=0;$tg715=0;$tg716=0;$tg717=0;$tg718=0;$tg719=0;$tg720=0;$tg721=0;$tg722=0;$tg723=0;$tg724=0;$tg725=0;$tg726=0;$tg727=0;$tg728=0;$tg729=0;$tg730=0;$tg731=0;$tg81=0;$tg82=0;$tg83=0;$tg84=0;$tg85=0;$tg86=0;$tg87=0;$tg88=0;$tg89=0;$tg810=0;$tg811=0;$tg812=0;$tg813=0;$tg814=0;$tg815=0;$tg816=0;$tg817=0;$tg818=0;$tg819=0;$tg820=0;$tg821=0;$tg822=0;$tg823=0;$tg824=0;$tg825=0;$tg826=0;$tg827=0;$tg828=0;$tg829=0;$tg830=0;$tg831=0;$tg91=0;$tg92=0;$tg93=0;$tg94=0;$tg95=0;$tg96=0;$tg97=0;$tg98=0;$tg99=0;$tg910=0;$tg911=0;$tg912=0;$tg913=0;$tg914=0;$tg915=0;$tg916=0;$tg917=0;$tg918=0;$tg919=0;$tg920=0;$tg921=0;$tg922=0;$tg923=0;$tg924=0;$tg925=0;$tg926=0;$tg927=0;$tg928=0;$tg929=0;$tg930=0;$tg931=0;$tg101=0;$tg102=0;$tg103=0;$tg104=0;$tg105=0;$tg106=0;$tg107=0;$tg108=0;$tg109=0;$tg1010=0;$tg1011=0;$tg1012=0;$tg1013=0;$tg1014=0;$tg1015=0;$tg1016=0;$tg1017=0;$tg1018=0;$tg1019=0;$tg1020=0;$tg1021=0;$tg1022=0;$tg1023=0;$tg1024=0;$tg1025=0;$tg1026=0;$tg1027=0;$tg1028=0;$tg1029=0;$tg1030=0;$tg1031=0;$tg1111=0;$tg1112=0;$tg1113=0;$tg1114=0;$tg1115=0;$tg1116=0;$tg1117=0;$tg1118=0;$tg1119=0;$tg11110=0;$tg11111=0;$tg11112=0;$tg11113=0;$tg11114=0;$tg11115=0;$tg11116=0;$tg11117=0;$tg11118=0;$tg11119=0;$tg11120=0;$tg11121=0;$tg11122=0;$tg11123=0;$tg11124=0;$tg11125=0;$tg11126=0;$tg11127=0;$tg11128=0;$tg11129=0;$tg11130=0;$tg11131=0;$tg1121=0;$tg1122=0;$tg1123=0;$tg1124=0;$tg1125=0;$tg1126=0;$tg1127=0;$tg1128=0;$tg1129=0;$tg11210=0;$tg11211=0;$tg11212=0;$tg11213=0;$tg11214=0;$tg11215=0;$tg11216=0;$tg11217=0;$tg11218=0;$tg11219=0;$tg11220=0;$tg11221=0;$tg11222=0;$tg11223=0;$tg11224=0;$tg11225=0;$tg11226=0;$tg11227=0;$tg11228=0;$tg11229=0;$tg11230=0;$tg11231=0;

                foreach ($sales->result() as $sale) {
                  
                    if (date('Y', strtotime($sale->sale_date)) == $tahun){
                      if ((date('m', strtotime($sale->sale_date)) == '1')){
                        $tg11 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg12 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg13 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg14 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg15 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg16 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg17 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg18 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg19 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg110 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg111 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg112 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg113 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg114 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg115 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg116 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg117 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg118 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg119 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg120 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg121 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg122 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg123 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg124 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg125 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg126 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg127 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg128 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg129 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg130 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg131 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '2') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg21 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg22 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg23 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg24 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg25 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg26 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg27 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg28 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg29 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg210 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg211 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg212 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg213 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg214 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg215 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg216 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg217 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg218 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg219 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg220 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg221 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg222 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg223 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg224 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg225 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg226 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg227 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg228 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg229 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg230 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg231 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '03') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg31 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg32 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg33 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg34 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg35 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg36 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg37 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg38 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg39 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg310 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg311 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg312 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg313 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg314 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg315 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg316 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg317 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg318 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg319 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg320 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg321 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg322 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg323 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg324 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg325 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg326 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg327 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg328 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg329 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg330 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg331 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '04') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg41 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg42 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg43 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg44 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg45 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg46 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg47 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg48 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg49 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg410 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg411 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg412 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg413 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg414 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg415 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg416 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg417 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg418 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg419 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg420 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg421 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg422 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg423 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg424 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg425 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg426 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg427 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg428 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg429 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg430 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg431 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '05') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg51 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg52 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg53 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg54 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg55 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg56 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg57 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg58 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg59 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg510 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg511 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg512 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg513 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg514 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg515 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg516 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg517 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg518 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg519 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg520 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg521 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg522 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg523 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg524 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg525 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg526 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg527 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg528 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg529 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg530 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg531 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '06') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg61 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg62 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg63 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg64 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg65 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg66 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg67 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg68 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg69 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg610 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg611 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg612 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg613 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg614 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg615 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg616 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg617 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg618 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg619 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg620 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg621 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg622 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg623 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg624 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg625 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg626 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg627 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg628 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg629 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg630 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg631 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '07') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg71 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg72 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg73 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg74 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg75 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg76 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg77 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg78 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg79 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg710 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg711 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg712 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg713 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg714 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg715 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg716 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg717 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg718 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg719 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg720 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg721 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg722 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg723 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg724 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg725 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg726 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg727 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg728 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg729 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg730 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg731 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '08') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg81 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg82 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg83 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg84 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg85 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg86 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg87 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg88 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg89 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg810 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg811 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg812 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg813 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg814 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg815 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg816 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg817 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg818 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg819 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg820 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg821 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg822 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg823 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg824 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg825 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg826 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg827 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg828 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg829 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg830 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg831 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '09') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg91 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg92 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg93 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg94 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg95 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg96 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg97 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg98 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg99 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg910 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg911 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg912 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg913 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg914 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg915 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg916 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg917 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg918 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg919 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg920 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg921 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg922 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg923 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg924 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg925 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg926 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg927 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg928 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg929 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg930 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg931 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '10') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg101 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg102 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg103 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg104 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg105 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg106 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg107 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg108 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg109 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg1010 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg1011 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg1012 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg1013 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg1014 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg1015 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg1016 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg1017 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg1018 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg1019 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg1020 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg1021 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg1022 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg1023 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg1024 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg1025 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg1026 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg1027 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg1028 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg1029 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg1030 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg1031 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '11') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg1111 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg1112 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg1113 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg1114 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg1115 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg1116 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg1117 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg1118 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg1119 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg11110 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg11111 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg11112 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg11113 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg11114 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg11115 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg11116 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg11117 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg11118 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg11119 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg11120 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg11121 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg11122 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg11123 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg11124 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg11125 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg11126 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg11127 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg11128 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg11129 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg11130 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg11131 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }else if ((date('m', strtotime($sale->sale_date)) == '12') && (date('Y', strtotime($sale->sale_date)) == $tahun)){
                        $tg1121 += (date('d', strtotime($sale->sale_date)) == '1')? 1 : 0;
                        $tg1122 += (date('d', strtotime($sale->sale_date)) == '2')? 1 : 0;
                        $tg1123 += (date('d', strtotime($sale->sale_date)) == '3')? 1 : 0;
                        $tg1124 += (date('d', strtotime($sale->sale_date)) == '4')? 1 : 0;
                        $tg1125 += (date('d', strtotime($sale->sale_date)) == '5')? 1 : 0;
                        $tg1126 += (date('d', strtotime($sale->sale_date)) == '6')? 1 : 0;
                        $tg1127 += (date('d', strtotime($sale->sale_date)) == '7')? 1 : 0;
                        $tg1128 += (date('d', strtotime($sale->sale_date)) == '8')? 1 : 0;
                        $tg1129 += (date('d', strtotime($sale->sale_date)) == '9')? 1 : 0;
                        $tg11210 += (date('d', strtotime($sale->sale_date)) == '10')? 1 : 0;
                        $tg11211 += (date('d', strtotime($sale->sale_date)) == '11')? 1 : 0;
                        $tg11212 += (date('d', strtotime($sale->sale_date)) == '12')? 1 : 0;
                        $tg11213 += (date('d', strtotime($sale->sale_date)) == '13')? 1 : 0;
                        $tg11214 += (date('d', strtotime($sale->sale_date)) == '14')? 1 : 0;
                        $tg11215 += (date('d', strtotime($sale->sale_date)) == '15')? 1 : 0;
                        $tg11216 += (date('d', strtotime($sale->sale_date)) == '16')? 1 : 0;
                        $tg11217 += (date('d', strtotime($sale->sale_date)) == '17')? 1 : 0;
                        $tg11218 += (date('d', strtotime($sale->sale_date)) == '18')? 1 : 0;
                        $tg11219 += (date('d', strtotime($sale->sale_date)) == '19')? 1 : 0;
                        $tg11220 += (date('d', strtotime($sale->sale_date)) == '20')? 1 : 0;
                        $tg11221 += (date('d', strtotime($sale->sale_date)) == '21')? 1 : 0;
                        $tg11222 += (date('d', strtotime($sale->sale_date)) == '22')? 1 : 0;
                        $tg11223 += (date('d', strtotime($sale->sale_date)) == '23')? 1 : 0;
                        $tg11224 += (date('d', strtotime($sale->sale_date)) == '24')? 1 : 0;
                        $tg11225 += (date('d', strtotime($sale->sale_date)) == '25')? 1 : 0;
                        $tg11226 += (date('d', strtotime($sale->sale_date)) == '26')? 1 : 0;
                        $tg11227 += (date('d', strtotime($sale->sale_date)) == '27')? 1 : 0;
                        $tg11228 += (date('d', strtotime($sale->sale_date)) == '28')? 1 : 0;
                        $tg11229 += (date('d', strtotime($sale->sale_date)) == '29')? 1 : 0;
                        $tg11230 += (date('d', strtotime($sale->sale_date)) == '30')? 1 : 0;
                        $tg11231 += (date('d', strtotime($sale->sale_date)) == '31')? 1 : 0;
                      }
                    }
                  
                }

              ?>
              <tr>
                <td>1</td>
                <td><?=angka($tg11);?></td>
                <td><?=angka($tg21);?></td>
                <td><?=angka($tg31);?></td>
                <td><?=angka($tg41);?></td>
                <td><?=angka($tg51);?></td>
                <td><?=angka($tg61);?></td>
                <td><?=angka($tg71);?></td>
                <td><?=angka($tg81);?></td>
                <td><?=angka($tg91);?></td>
                <td><?=angka($tg101);?></td>
                <td><?=angka($tg1111);?></td>
                <td><?=angka($tg1121);?></td>
              </tr>
              <tr>
                <td>2</td>
                <td><?=angka($tg12);?></td>
                <td><?=angka($tg22);?></td>
                <td><?=angka($tg32);?></td>
                <td><?=angka($tg42);?></td>
                <td><?=angka($tg52);?></td>
                <td><?=angka($tg62);?></td>
                <td><?=angka($tg72);?></td>
                <td><?=angka($tg82);?></td>
                <td><?=angka($tg92);?></td>
                <td><?=angka($tg102);?></td>
                <td><?=angka($tg1112);?></td>
                <td><?=angka($tg1122);?></td>
              </tr>
              <tr>
                <td>3</td>
                <td><?=angka($tg13);?></td>
                <td><?=angka($tg23);?></td>
                <td><?=angka($tg33);?></td>
                <td><?=angka($tg43);?></td>
                <td><?=angka($tg53);?></td>
                <td><?=angka($tg63);?></td>
                <td><?=angka($tg73);?></td>
                <td><?=angka($tg83);?></td>
                <td><?=angka($tg93);?></td>
                <td><?=angka($tg103);?></td>
                <td><?=angka($tg1113);?></td>
                <td><?=angka($tg1123);?></td>
              </tr>
              <tr>
                <td>4</td>
                <td><?=angka($tg14);?></td>
                <td><?=angka($tg24);?></td>
                <td><?=angka($tg34);?></td>
                <td><?=angka($tg44);?></td>
                <td><?=angka($tg54);?></td>
                <td><?=angka($tg64);?></td>
                <td><?=angka($tg74);?></td>
                <td><?=angka($tg84);?></td>
                <td><?=angka($tg94);?></td>
                <td><?=angka($tg104);?></td>
                <td><?=angka($tg1114);?></td>
                <td><?=angka($tg1124);?></td>
              </tr>
              <tr>
                <td>5</td>
                <td><?=angka($tg15);?></td>
                <td><?=angka($tg25);?></td>
                <td><?=angka($tg35);?></td>
                <td><?=angka($tg45);?></td>
                <td><?=angka($tg55);?></td>
                <td><?=angka($tg65);?></td>
                <td><?=angka($tg75);?></td>
                <td><?=angka($tg85);?></td>
                <td><?=angka($tg95);?></td>
                <td><?=angka($tg105);?></td>
                <td><?=angka($tg1115);?></td>
                <td><?=angka($tg1125);?></td>
              </tr>
              <tr>
                <td>6</td>
                <td><?=angka($tg16);?></td>
                <td><?=angka($tg26);?></td>
                <td><?=angka($tg36);?></td>
                <td><?=angka($tg46);?></td>
                <td><?=angka($tg56);?></td>
                <td><?=angka($tg66);?></td>
                <td><?=angka($tg76);?></td>
                <td><?=angka($tg86);?></td>
                <td><?=angka($tg96);?></td>
                <td><?=angka($tg106);?></td>
                <td><?=angka($tg1116);?></td>
                <td><?=angka($tg1126);?></td>
              </tr>
              <tr>
                <td>7</td>
                <td><?=angka($tg17);?></td>
                <td><?=angka($tg27);?></td>
                <td><?=angka($tg37);?></td>
                <td><?=angka($tg47);?></td>
                <td><?=angka($tg57);?></td>
                <td><?=angka($tg67);?></td>
                <td><?=angka($tg77);?></td>
                <td><?=angka($tg87);?></td>
                <td><?=angka($tg97);?></td>
                <td><?=angka($tg107);?></td>
                <td><?=angka($tg1117);?></td>
                <td><?=angka($tg1127);?></td>
              </tr>
              <tr>
                <td>8</td>
                <td><?=angka($tg18);?></td>
                <td><?=angka($tg28);?></td>
                <td><?=angka($tg38);?></td>
                <td><?=angka($tg48);?></td>
                <td><?=angka($tg58);?></td>
                <td><?=angka($tg68);?></td>
                <td><?=angka($tg78);?></td>
                <td><?=angka($tg88);?></td>
                <td><?=angka($tg98);?></td>
                <td><?=angka($tg108);?></td>
                <td><?=angka($tg1118);?></td>
                <td><?=angka($tg1128);?></td>
              </tr>
              <tr>
                <td>9</td>
                <td><?=angka($tg19);?></td>
                <td><?=angka($tg29);?></td>
                <td><?=angka($tg39);?></td>
                <td><?=angka($tg49);?></td>
                <td><?=angka($tg59);?></td>
                <td><?=angka($tg69);?></td>
                <td><?=angka($tg79);?></td>
                <td><?=angka($tg89);?></td>
                <td><?=angka($tg99);?></td>
                <td><?=angka($tg109);?></td>
                <td><?=angka($tg1119);?></td>
                <td><?=angka($tg1129);?></td>
              </tr>
              <tr>
                <td>10</td>
                <td><?=angka($tg110);?></td>
                <td><?=angka($tg210);?></td>
                <td><?=angka($tg310);?></td>
                <td><?=angka($tg410);?></td>
                <td><?=angka($tg510);?></td>
                <td><?=angka($tg610);?></td>
                <td><?=angka($tg710);?></td>
                <td><?=angka($tg810);?></td>
                <td><?=angka($tg910);?></td>
                <td><?=angka($tg1010);?></td>
                <td><?=angka($tg11110);?></td>
                <td><?=angka($tg11210);?></td>
              </tr>
              <tr>
                <td>11</td>
                <td><?=angka($tg111);?></td>
                <td><?=angka($tg211);?></td>
                <td><?=angka($tg311);?></td>
                <td><?=angka($tg411);?></td>
                <td><?=angka($tg511);?></td>
                <td><?=angka($tg611);?></td>
                <td><?=angka($tg711);?></td>
                <td><?=angka($tg811);?></td>
                <td><?=angka($tg911);?></td>
                <td><?=angka($tg1011);?></td>
                <td><?=angka($tg11111);?></td>
                <td><?=angka($tg11211);?></td>
              </tr>
              <tr>
                <td>12</td>
                <td><?=angka($tg112);?></td>
                <td><?=angka($tg212);?></td>
                <td><?=angka($tg312);?></td>
                <td><?=angka($tg412);?></td>
                <td><?=angka($tg512);?></td>
                <td><?=angka($tg612);?></td>
                <td><?=angka($tg712);?></td>
                <td><?=angka($tg812);?></td>
                <td><?=angka($tg912);?></td>
                <td><?=angka($tg1012);?></td>
                <td><?=angka($tg11112);?></td>
                <td><?=angka($tg11212);?></td>
              </tr>
              <tr>
                <td>13</td>
                <td><?=angka($tg113);?></td>
                <td><?=angka($tg213);?></td>
                <td><?=angka($tg313);?></td>
                <td><?=angka($tg413);?></td>
                <td><?=angka($tg513);?></td>
                <td><?=angka($tg613);?></td>
                <td><?=angka($tg713);?></td>
                <td><?=angka($tg813);?></td>
                <td><?=angka($tg913);?></td>
                <td><?=angka($tg1013);?></td>
                <td><?=angka($tg11113);?></td>
                <td><?=angka($tg11213);?></td>
              </tr>
              <tr>
                <td>14</td>
                <td><?=angka($tg114);?></td>
                <td><?=angka($tg214);?></td>
                <td><?=angka($tg314);?></td>
                <td><?=angka($tg414);?></td>
                <td><?=angka($tg514);?></td>
                <td><?=angka($tg614);?></td>
                <td><?=angka($tg714);?></td>
                <td><?=angka($tg814);?></td>
                <td><?=angka($tg914);?></td>
                <td><?=angka($tg1014);?></td>
                <td><?=angka($tg11114);?></td>
                <td><?=angka($tg11214);?></td>
              </tr>
              <tr>
                <td>15</td>
                <td><?=angka($tg115);?></td>
                <td><?=angka($tg215);?></td>
                <td><?=angka($tg315);?></td>
                <td><?=angka($tg415);?></td>
                <td><?=angka($tg515);?></td>
                <td><?=angka($tg615);?></td>
                <td><?=angka($tg715);?></td>
                <td><?=angka($tg815);?></td>
                <td><?=angka($tg915);?></td>
                <td><?=angka($tg1015);?></td>
                <td><?=angka($tg11115);?></td>
                <td><?=angka($tg11215);?></td>
              </tr>
              <tr>
                <td>16</td>
                <td><?=angka($tg116);?></td>
                <td><?=angka($tg216);?></td>
                <td><?=angka($tg316);?></td>
                <td><?=angka($tg416);?></td>
                <td><?=angka($tg516);?></td>
                <td><?=angka($tg616);?></td>
                <td><?=angka($tg716);?></td>
                <td><?=angka($tg816);?></td>
                <td><?=angka($tg916);?></td>
                <td><?=angka($tg1016);?></td>
                <td><?=angka($tg11116);?></td>
                <td><?=angka($tg11216);?></td>
              </tr>
              <tr>
                <td>17</td>
                <td><?=angka($tg117);?></td>
                <td><?=angka($tg217);?></td>
                <td><?=angka($tg317);?></td>
                <td><?=angka($tg417);?></td>
                <td><?=angka($tg517);?></td>
                <td><?=angka($tg617);?></td>
                <td><?=angka($tg717);?></td>
                <td><?=angka($tg817);?></td>
                <td><?=angka($tg917);?></td>
                <td><?=angka($tg1017);?></td>
                <td><?=angka($tg11117);?></td>
                <td><?=angka($tg11217);?></td>
              </tr>
              <tr>
                <td>18</td>
                <td><?=angka($tg118);?></td>
                <td><?=angka($tg218);?></td>
                <td><?=angka($tg318);?></td>
                <td><?=angka($tg418);?></td>
                <td><?=angka($tg518);?></td>
                <td><?=angka($tg618);?></td>
                <td><?=angka($tg718);?></td>
                <td><?=angka($tg818);?></td>
                <td><?=angka($tg918);?></td>
                <td><?=angka($tg1018);?></td>
                <td><?=angka($tg11118);?></td>
                <td><?=angka($tg11218);?></td>
              </tr>
              <tr>
                <td>19</td>
                <td><?=angka($tg119);?></td>
                <td><?=angka($tg219);?></td>
                <td><?=angka($tg319);?></td>
                <td><?=angka($tg419);?></td>
                <td><?=angka($tg519);?></td>
                <td><?=angka($tg619);?></td>
                <td><?=angka($tg719);?></td>
                <td><?=angka($tg819);?></td>
                <td><?=angka($tg919);?></td>
                <td><?=angka($tg1019);?></td>
                <td><?=angka($tg11119);?></td>
                <td><?=angka($tg11219);?></td>
              </tr>
              <tr>
                <td>20</td>
                <td><?=angka($tg120);?></td>
                <td><?=angka($tg220);?></td>
                <td><?=angka($tg320);?></td>
                <td><?=angka($tg420);?></td>
                <td><?=angka($tg520);?></td>
                <td><?=angka($tg620);?></td>
                <td><?=angka($tg720);?></td>
                <td><?=angka($tg820);?></td>
                <td><?=angka($tg920);?></td>
                <td><?=angka($tg1020);?></td>
                <td><?=angka($tg11120);?></td>
                <td><?=angka($tg11220);?></td>
              </tr>
              <tr>
                <td>21</td>
                <td><?=angka($tg121);?></td>
                <td><?=angka($tg221);?></td>
                <td><?=angka($tg321);?></td>
                <td><?=angka($tg421);?></td>
                <td><?=angka($tg521);?></td>
                <td><?=angka($tg621);?></td>
                <td><?=angka($tg721);?></td>
                <td><?=angka($tg821);?></td>
                <td><?=angka($tg921);?></td>
                <td><?=angka($tg1021);?></td>
                <td><?=angka($tg11121);?></td>
                <td><?=angka($tg11221);?></td>
              </tr>
              <tr>
                <td>22</td>
                <td><?=angka($tg122);?></td>
                <td><?=angka($tg222);?></td>
                <td><?=angka($tg322);?></td>
                <td><?=angka($tg422);?></td>
                <td><?=angka($tg522);?></td>
                <td><?=angka($tg622);?></td>
                <td><?=angka($tg722);?></td>
                <td><?=angka($tg822);?></td>
                <td><?=angka($tg922);?></td>
                <td><?=angka($tg1022);?></td>
                <td><?=angka($tg11122);?></td>
                <td><?=angka($tg11222);?></td>
              </tr>
              <tr>
                <td>23</td>
                <td><?=angka($tg123);?></td>
                <td><?=angka($tg223);?></td>
                <td><?=angka($tg323);?></td>
                <td><?=angka($tg423);?></td>
                <td><?=angka($tg523);?></td>
                <td><?=angka($tg623);?></td>
                <td><?=angka($tg723);?></td>
                <td><?=angka($tg823);?></td>
                <td><?=angka($tg923);?></td>
                <td><?=angka($tg1023);?></td>
                <td><?=angka($tg11123);?></td>
                <td><?=angka($tg11223);?></td>
              </tr>
              <tr>
                <td>24</td>
                <td><?=angka($tg124);?></td>
                <td><?=angka($tg224);?></td>
                <td><?=angka($tg324);?></td>
                <td><?=angka($tg424);?></td>
                <td><?=angka($tg524);?></td>
                <td><?=angka($tg624);?></td>
                <td><?=angka($tg724);?></td>
                <td><?=angka($tg824);?></td>
                <td><?=angka($tg924);?></td>
                <td><?=angka($tg1024);?></td>
                <td><?=angka($tg11124);?></td>
                <td><?=angka($tg11224);?></td>
              </tr>
              <tr>
                <td>25</td>
                <td><?=angka($tg125);?></td>
                <td><?=angka($tg225);?></td>
                <td><?=angka($tg325);?></td>
                <td><?=angka($tg425);?></td>
                <td><?=angka($tg525);?></td>
                <td><?=angka($tg625);?></td>
                <td><?=angka($tg725);?></td>
                <td><?=angka($tg825);?></td>
                <td><?=angka($tg925);?></td>
                <td><?=angka($tg1025);?></td>
                <td><?=angka($tg11125);?></td>
                <td><?=angka($tg11225);?></td>
              </tr>
              <tr>
                <td>26</td>
                <td><?=angka($tg126);?></td>
                <td><?=angka($tg226);?></td>
                <td><?=angka($tg326);?></td>
                <td><?=angka($tg426);?></td>
                <td><?=angka($tg526);?></td>
                <td><?=angka($tg626);?></td>
                <td><?=angka($tg726);?></td>
                <td><?=angka($tg826);?></td>
                <td><?=angka($tg926);?></td>
                <td><?=angka($tg1026);?></td>
                <td><?=angka($tg11126);?></td>
                <td><?=angka($tg11226);?></td>
              </tr>
              <tr>
                <td>27</td>
                <td><?=angka($tg127);?></td>
                <td><?=angka($tg227);?></td>
                <td><?=angka($tg327);?></td>
                <td><?=angka($tg427);?></td>
                <td><?=angka($tg527);?></td>
                <td><?=angka($tg627);?></td>
                <td><?=angka($tg727);?></td>
                <td><?=angka($tg827);?></td>
                <td><?=angka($tg927);?></td>
                <td><?=angka($tg1027);?></td>
                <td><?=angka($tg11127);?></td>
                <td><?=angka($tg11227);?></td>
              </tr>
              <tr>
                <td>28</td>
                <td><?=angka($tg128);?></td>
                <td><?=angka($tg228);?></td>
                <td><?=angka($tg328);?></td>
                <td><?=angka($tg428);?></td>
                <td><?=angka($tg528);?></td>
                <td><?=angka($tg628);?></td>
                <td><?=angka($tg728);?></td>
                <td><?=angka($tg828);?></td>
                <td><?=angka($tg928);?></td>
                <td><?=angka($tg1028);?></td>
                <td><?=angka($tg11128);?></td>
                <td><?=angka($tg11228);?></td>
              </tr>
              <tr>
                <td>29</td>
                <td><?=angka($tg129);?></td>
                <td><?=angka($tg229);?></td>
                <td><?=angka($tg329);?></td>
                <td><?=angka($tg429);?></td>
                <td><?=angka($tg529);?></td>
                <td><?=angka($tg629);?></td>
                <td><?=angka($tg729);?></td>
                <td><?=angka($tg829);?></td>
                <td><?=angka($tg929);?></td>
                <td><?=angka($tg1029);?></td>
                <td><?=angka($tg11129);?></td>
                <td><?=angka($tg11229);?></td>
              </tr>
              <tr>
                <td>30</td>
                <td><?=angka($tg130);?></td>
                <td><?=angka($tg230);?></td>
                <td><?=angka($tg330);?></td>
                <td><?=angka($tg430);?></td>
                <td><?=angka($tg530);?></td>
                <td><?=angka($tg630);?></td>
                <td><?=angka($tg730);?></td>
                <td><?=angka($tg830);?></td>
                <td><?=angka($tg930);?></td>
                <td><?=angka($tg1030);?></td>
                <td><?=angka($tg11130);?></td>
                <td><?=angka($tg11230);?></td>
              </tr>
              <tr>
                <td>31</td>
                <td><?=angka($tg131);?></td>
                <td><?=angka($tg231);?></td>
                <td><?=angka($tg331);?></td>
                <td><?=angka($tg431);?></td>
                <td><?=angka($tg531);?></td>
                <td><?=angka($tg631);?></td>
                <td><?=angka($tg731);?></td>
                <td><?=angka($tg831);?></td>
                <td><?=angka($tg931);?></td>
                <td><?=angka($tg1031);?></td>
                <td><?=angka($tg11131);?></td>
                <td><?=angka($tg11231);?></td>
              </tr>
            </tbody>
            <tfoot>
              <tr style="font-weight: bold;">
                <td>Total</td>
                <td><?=angka($tg11+$tg12+$tg13+$tg14+$tg15+$tg16+$tg17+$tg18+$tg19+$tg110+$tg111+$tg112+$tg113+$tg114+$tg115+$tg116+$tg117+$tg118+$tg119+$tg120+$tg121+$tg122+$tg123+$tg124+$tg125+$tg126+$tg127+$tg128+$tg129+$tg130+$tg131);?></td>
                <td><?=angka($tg21+$tg22+$tg23+$tg24+$tg25+$tg26+$tg27+$tg28+$tg29+$tg210+$tg211+$tg212+$tg213+$tg214+$tg215+$tg216+$tg217+$tg218+$tg219+$tg220+$tg221+$tg222+$tg223+$tg224+$tg225+$tg226+$tg227+$tg228+$tg229+$tg230+$tg231);?></td>
                <td><?=angka($tg31+$tg32+$tg33+$tg34+$tg35+$tg36+$tg37+$tg38+$tg39+$tg310+$tg311+$tg312+$tg313+$tg314+$tg315+$tg316+$tg317+$tg318+$tg319+$tg320+$tg321+$tg322+$tg323+$tg324+$tg325+$tg326+$tg327+$tg328+$tg329+$tg330+$tg331);?></td>
                <td><?=angka($tg41+$tg42+$tg43+$tg44+$tg45+$tg46+$tg47+$tg48+$tg49+$tg410+$tg411+$tg412+$tg413+$tg414+$tg415+$tg416+$tg417+$tg418+$tg419+$tg420+$tg421+$tg422+$tg423+$tg424+$tg425+$tg426+$tg427+$tg428+$tg429+$tg430+$tg431);?></td>
                <td><?=angka($tg51+$tg52+$tg53+$tg54+$tg55+$tg56+$tg57+$tg58+$tg59+$tg510+$tg511+$tg512+$tg513+$tg514+$tg515+$tg516+$tg517+$tg518+$tg519+$tg520+$tg521+$tg522+$tg523+$tg524+$tg525+$tg526+$tg527+$tg528+$tg529+$tg530+$tg531);?></td>
                <td><?=angka($tg61+$tg62+$tg63+$tg64+$tg65+$tg66+$tg67+$tg68+$tg69+$tg610+$tg611+$tg612+$tg613+$tg614+$tg615+$tg616+$tg617+$tg618+$tg619+$tg620+$tg621+$tg622+$tg623+$tg624+$tg625+$tg626+$tg627+$tg628+$tg629+$tg630+$tg631);?></td>
                <td><?=angka($tg71+$tg72+$tg73+$tg74+$tg75+$tg76+$tg77+$tg78+$tg79+$tg710+$tg711+$tg712+$tg713+$tg714+$tg715+$tg716+$tg717+$tg718+$tg719+$tg720+$tg721+$tg722+$tg723+$tg724+$tg725+$tg726+$tg727+$tg728+$tg729+$tg730+$tg731);?></td>
                <td><?=angka($tg81+$tg82+$tg83+$tg84+$tg85+$tg86+$tg87+$tg88+$tg89+$tg810+$tg811+$tg812+$tg813+$tg814+$tg815+$tg816+$tg817+$tg818+$tg819+$tg820+$tg821+$tg822+$tg823+$tg824+$tg825+$tg826+$tg827+$tg828+$tg829+$tg830+$tg831);?></td>
                <td><?=angka($tg91+$tg92+$tg93+$tg94+$tg95+$tg96+$tg97+$tg98+$tg99+$tg910+$tg911+$tg912+$tg913+$tg914+$tg915+$tg916+$tg917+$tg918+$tg919+$tg920+$tg921+$tg922+$tg923+$tg924+$tg925+$tg926+$tg927+$tg928+$tg929+$tg930+$tg931);?></td>
                <td><?=angka($tg101+$tg102+$tg103+$tg104+$tg105+$tg106+$tg107+$tg108+$tg109+$tg1010+$tg1011+$tg1012+$tg1013+$tg1014+$tg1015+$tg1016+$tg1017+$tg1018+$tg1019+$tg1020+$tg1021+$tg1022+$tg1023+$tg1024+$tg1025+$tg1026+$tg1027+$tg1028+$tg1029+$tg1030+$tg1031);?></td>
                <td><?=angka($tg1111+$tg1112+$tg1113+$tg1114+$tg1115+$tg1116+$tg1117+$tg1118+$tg1119+$tg11110+$tg11111+$tg11112+$tg11113+$tg11114+$tg11115+$tg11116+$tg11117+$tg11118+$tg11119+$tg11120+$tg11121+$tg11122+$tg11123+$tg11124+$tg11125+$tg11126+$tg11127+$tg11128+$tg11129+$tg11130+$tg11131);?></td>
                <td><?=angka($tg1121+$tg1122+$tg1123+$tg1124+$tg1125+$tg1126+$tg1127+$tg1128+$tg1129+$tg11210+$tg11211+$tg11212+$tg11213+$tg11214+$tg11215+$tg11216+$tg11217+$tg11218+$tg11219+$tg11220+$tg11221+$tg11222+$tg11223+$tg11224+$tg11225+$tg11226+$tg11227+$tg11228+$tg11229+$tg11230+$tg11231);?></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">

    var table;
    $(document).ready(function() {
      //datatables
      table = $('#data_table').DataTable({ 
          "processing": false, 
          "serverSide": false, 
          "order": [[0, 'desc']], 
          "sort": false,
          "lengthMenu": [[31, 10, -1], [31, 10, "All"]],
          "bFilter": true,
          <?php if($this->session->userdata('type') == 'admin'){ ?>
            "dom": 'Brt', //lBfrtip
          <?php }else{ ?>
            "dom": 'rt', //lBfrtip
          <?php } ?>
          "buttons": [
            {
              "extend": 'print',
              "className": 'btn btn-primary float-right ml-1 hidden-phone',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            },
            {
              "extend": 'excel',
              "className": 'btn btn-primary float-right ml-1 hidden-phone',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            },{
              "extend": 'copy',
              "className": 'btn btn-primary float-right ml-1 hidden-phone',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            },{
              "extend": 'pdf',
              "className": 'btn btn-primary float-right ml-1 hidden-phone',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            }
          ],
              
      });

      table.buttons().container().appendTo( $('.placing', table.table().container() ) );
      
      $('#bv, #sale, #tahun, #produk').change( function() {
          location.replace('?bv='+$('#bv').val()+'&sale='+$('#sale').val()+'&tahun='+$('#tahun').val()+'&produk='+$('#produk').val());
      } );

    });
  </script>
