<?php namespace App\Models;

use CodeIgniter\Model;

class RememberedLoginModel extends Model
{
    protected $table      = 'remembered_logins'; // cambia si tu tabla tiene otro nombre
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['user_id', 'token', 'expires_at'];

    public function deleteExpired()
    {
        $builder = $this->builder();
        $builder->where('expires_at <', date('Y-m-d H:i:s'));
        $builder->delete();

        return $this->db->affectedRows(); // Devuelve cantidad de filas borradas
    }
}
