<?php
namespace App\Models;

use App\Core\Database;

use PDO;

// PSR

class News 
{ 

    public function getLatestRow()
    {
        $stmt = Database::getConnection()->query("SELECT * FROM news ORDER BY date DESC LIMIT 1");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = Database::getConnection()->prepare("SELECT *, DATE_FORMAT(date, '%d.%m.%Y') as formatted_date FROM news WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getCount()
    {
        $stmt = Database::getConnection()->query("SELECT COUNT(*) as total FROM news");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getRows($offset, $perPage)
    {
        $stmt = Database::getConnection()->query("SELECT *, DATE_FORMAT(date, '%d.%m.%Y') as formatted_date FROM news ORDER BY date DESC LIMIT $offset, $perPage");
        $stmt->execute();
        //$stmt->execute([
        //    ':offset' => $offset,
        //    ':perPage' => $perPage
        //]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}