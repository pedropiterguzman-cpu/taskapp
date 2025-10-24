<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class User extends Entity
{
    // Verifica si la contraseña ingresada coincide con el hash almacenado
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password); // Cambiado a $this->password
    }
}
