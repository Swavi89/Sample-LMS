<?php

class BookGateway
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function insert(Book $book): bool
    {
        $sql = "INSERT INTO books (title, author, availability) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $title = $book->getTitle();
        $author = $book->getAuthor();
        $availability = $book->getAvailability();

        $stmt->bind_param("ssi", $title, $author, $availability);
        return $stmt->execute();
    }

    public function all(): array
    {
        $result = $this->conn->query("SELECT * FROM books ORDER BY book_id DESC");
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM books WHERE book_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function update(Book $book): bool
    {
        $sql = "UPDATE books SET title = ?, author = ? WHERE book_id = ?";
        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }
        $title  = $book->getTitle();
        $author = $book->getAuthor();
        $book_id     = $book->getBookId();

        $stmt->bind_param("ssi", $title, $author, $book_id);
        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM books WHERE book_id = ?";
        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
