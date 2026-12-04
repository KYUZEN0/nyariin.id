<?php
require_once __DIR__ . '/../core/Model.php';

class Admin extends Model
{
    protected string $table = 'admin';
    protected string $primaryKey = 'id_admin';

    public function findByUsername(string $username)
    {
        return $this->findBy('username', $username);
    }
}
