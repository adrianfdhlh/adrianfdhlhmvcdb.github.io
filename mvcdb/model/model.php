<?php
require_once __DIR__.'/database.php';
require_once __DIR__.'/book.php';

class Model {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->Connect();
    }

    public function getBookList() {
        // here goes some hardcoded values to simulate the database
        $stmt = $this->db->query("SELECT id, title, author, description
        FROM books
        ORDER BY id ASC");

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $books = [];

        foreach ($rows as $row) {
            $books[$row['id']] = new Book($row['id'], $row['title'], $row['author'], $row['description']);
        }
        return $books;
    }

    public function getBook($title) {
        $stmt = $this->db->prepare("SELECT id, title, author, description
        FROM books
        WHERE id = :id");
        $stmt->bindValue(':id', $title, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }
            return new Book(
            $row['id'], 
            $row['title'], 
            $row['author'], 
            $row['description']
        );
    }
}
?>