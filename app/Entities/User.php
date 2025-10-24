<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class User extends Entity
{
    protected $dates = ['reset_expires_at'];

    // Verifica contraseña
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    // Genera token de restablecimiento
    public function startPasswordReset(): void
    {
        $this->reset_token = bin2hex(random_bytes(16));
        $this->reset_expires_at = date('Y-m-d H:i:s', time() + 3600);
    }

    // Limpia token
    public function completePasswordReset(): void
    {
        $this->reset_token = null;
        $this->reset_expires_at = null;
    }

    // Hashea contraseña automáticamente
    protected function setPassword(string $password)
    {
        $this->attributes['password'] = password_hash($password, PASSWORD_DEFAULT);
    }
}
