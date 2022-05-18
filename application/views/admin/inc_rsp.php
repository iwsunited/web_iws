
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-cash-refund"></i> MEMBER PAYOUT TEST</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Report</a></li>
            <li class="breadcrumb-item active" aria-current="page">Payout</li>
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
        <?php 
          $this->db->order_by('bonustemp_id', 'desc');
          $get = $this->db->get('master_bonustemp');
          $histori = $get->result_array();
          $data_bonus = $get->result();

          // Get omset Hari Ini
          $tanggal_omset = $get->row()->bonustemp_created;

          $this->db->where('sale_status', 'sukses');
          $this->db->where('DATE(sale_date)', date('Y-m-d', strtotime($tanggal_omset)));
          $this->db->where('sale_type !=', 'Repeat Order');
          $this->db->where('date(sale_date)', date('Y-m-d'));
          $data = $this->db->get('master_sale');
          $omset = 0;
          foreach ($data->result() as $oms) {
            if ($oms->sale_type == 'Upgrade'){
              $omset += $oms->sale_price/2;  
            }else{
              $omset += $oms->sale_price;
            }
          }

          if ($omset > 0){
            // Get index maksimum bonus pasangan;
            $indexxxxxxx = option('index_bonus');
            $indexnya = 51.25;
            if ($indexxxxxxx != ''){
              $indexnya = $indexxxxxxx; 
            }
            $indexbonus = ($indexnya/100 * $omset);
            echo 'Omset '.$omset; echo "\n";
            echo 'Index '.$indexbonus; echo "\n";
            $total_bonus = 0;
            $sisa_bonus = 0;
            foreach ($data_bonus as $bonustemp) {
              if ($bonustemp->bonustemp_type == 'P'){
                $total_bonus += $bonustemp->bonustemp_amount;
              }
            }

            // Cek apakah bonus lebih dari perkiraan index bonus
            if ($total_bonus < $indexbonus){
              // Semua member mendapatkan bonus pasangan sesuai dengan amount awal
              echo 'Bonus Tetap sesuai 200.000 dan 400.000'; echo "\n";
              echo "Total Bonus = ".$total_bonus; echo "\n";
              echo "Total Payout = ".$total_bonus/100; echo "\n";
            }else{
              $bonus200=0;
              $bonus400=0;
              $totalbonus200400 = 0;

              foreach ($data_bonus as $bonus) {
                if ($bonus->bonustemp_amount == '200000'){
                  $bonus200++;
                }else{
                  $bonus200=$bonus200+2;
                }
              }

              $nominal_bonus = floor($indexbonus/$bonus200);

              $totalharga = ceil($nominal_bonus);
              $minus_amiunt = substr($totalharga,-3);
              $amountbonus_200 = $nominal_bonus - $minus_amiunt;

              function sisa_flashout($secure_id='',$limit='');
              {
                $this->db->where('DATE(bonus_date)', date('Y-m-d'));
    
                $this->db->where('bonus_secureid', $secure_id);
                $this->db->where('bonus_name', 'PASANGAN');
                $this->db->select_sum('bonus_amount');
                $query  = $this->db->get('master_bonus')->row();

                $sisa_flashout  = $limit - $query->bonus_amount;

                return $sisa_flashout;
              }

              foreach ($data_bonus as $bonus) {
                if ($bonus->bonustemp_amount == '200000'){
                  // cek flashout member
                  $sisa_flashout = $this->sisa_flashout($bonus->bonustemp_secureid, '2000000');

                  if ($sisa_flashout >= $amountbonus_200){
                    $totalbonus200400 += $amountbonus_200;
                  }else{
                    if ($sisa_flashout > 0){
                      $totalbonus200400 += $sisa_flashout;
                    }
                  }
                }else{
                  $sisa_flashout = $this->sisa_flashout($bonus->bonustemp_secureid, '4500000');

                  if ($sisa_flashout >= ($amountbonus_200*2)){
                    $totalbonus200400 += ($amountbonus_200*2);
                  }else{
                    if ($sisa_flashout > 0){
                      $totalbonus200400 += $sisa_flashout;
                    }
                  }
                }
              }

              
              echo 'Nominal Bonus Payout 200.000= '. $amountbonus_200; echo "\n";
              echo 'Nominal Bonus Payout 400.000= '. $amountbonus_200*2; echo "\n";
              echo "Total Bonus = ".$totalbonus200400; echo "\n";
              echo "Total Payout = ".$totalbonus200400/100; echo "\n";
            }
            echo 'Sisa Hasil Pembulatan : '.$sisa_bonus;
          }
        ?>
    	</div>
  	</div>
  </div>
</div>