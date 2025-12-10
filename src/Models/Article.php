<?php

namespace App\Models;

use App\Database;
use PDO;

class Article {

    public static function all() {
        $db = (new Database())->connect();
        $statement = $db->query("SELECT * FROM articles ORDER BY id DESC");
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = (new Database())->connect();
        $statement = $db->prepare("SELECT * FROM articles WHERE id = ?");
        $statement->execute([$id]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($title, $content) {
        $db = (new Database())->connect();
        $statement = $db->prepare("INSERT INTO articles(title, content) VALUES (?, ?)");
        return $statement->execute([$title, $content]);
    }

    public static function update($id, $title, $content) {
        $db = (new Database())->connect();
        $statement = $db->prepare("UPDATE articles SET title = ?, content = ? WHERE id = ?");
        return $statement->execute([$title, $content, $id]);
    }

    public static function delete($id) {
        $db = (new Database())->connect();
        $statement = $db->prepare("DELETE FROM articles WHERE id = ?");
        return $statement->execute([$id]);
    }
}
