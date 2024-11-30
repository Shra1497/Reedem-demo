<?php namespace App\Models;

use CodeIgniter\Model;

class Payment_model extends Model
{
    
    public function savePayment($data){
        $query = $this->db->table('payment')->insert($data);
        return $query;
    }
  
}

