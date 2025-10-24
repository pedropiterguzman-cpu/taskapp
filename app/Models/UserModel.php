<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\User;

/**
 * ================================================================
 *  Modelo UserModel
 * ---------------------------------------------------------------
 * Encargado de gestionar todas las operaciones relacionadas
 * con los usuarios de la base de datos:
 *  - Búsqueda por email
 *  - Obtención del usuario por token de restablecimiento
 *  - Actualización de perfil y contraseña
 *  - Manejo de imagen de perfil
 * ================================================================
 */
class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = User::class;
    protected $allowedFields = [
        'email', 'password', 'name', 'username',
        'profile_image', 'is_active',
        'reset_token', 'reset_expires_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function findByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }

    public function getUserForPasswordReset(string $token)
    {
        $user = $this->where('reset_token', $token)->first();
        if (!$user || strtotime($user->reset_expires_at) < time()) return null;
        return $user;
    }

    public function updateProfileImage(int $userId, string $filename): bool
    {
        return $this->update($userId, ['profile_image' => $filename]);
    }
}
