<?php 
namespace App\Models;
USE PDO;


class Pos
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create()
    {
        
    }
}