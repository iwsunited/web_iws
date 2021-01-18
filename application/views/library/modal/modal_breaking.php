<?php $data_breaking=$this->db->get_where('master_breaking', ['breaking_id' => $this->input->get('id')])->row(); ?>

<?=$data_breaking->breaking_text?>