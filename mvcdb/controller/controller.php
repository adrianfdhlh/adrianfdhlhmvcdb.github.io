<?php
// controller.php file

require_once __DIR__.'/../model/model.php';

class Controller {
    public $model;

    public function __construct() {
        $this->model = new Model();
    }

    public function invoke() {
        if (!isset($_GET['book'])) {
            // no special book is requested, we'll show a list of all available books
            $books = $this->model->getBookList();
            require_once __DIR__.'/../view/booklist.php';
        } else {
            $id = (int)$_GET['book'];
            $book = $this->model->getBook($id);

            if ($book === null) {
                echo "<h3>Book not found!</h3>";
                echo "<p><a href='index.php'>Back to book list</a></p>";
                return;
            }
            require_once __DIR__.'/../view/viewbook.php';
        }
    }
}