<?php

class LibraryGateway
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // Borrow a book
    public function borrowBook(int $member_id, int $book_id): bool
    {
        // Check if book is available
        $stmt = $this->conn->prepare("SELECT availability FROM books WHERE book_id = ?");
        $stmt->bind_param("i", $book_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if (!$result || $result['availability'] == 0) {
            return false; // Book not available
        }

        // Insert borrow record

        $stmt = $this->conn->prepare("INSERT INTO libraries (member_fk_id, book_fk_id)
         VALUES (?, ?)");
        $stmt->bind_param("ii", $member_id, $book_id);

        if ($stmt->execute()) {
            // Update book availability to 0 (unavailable)
            $update = $this->conn->prepare("UPDATE books SET availability = 0 WHERE book_id = ?");
            $update->bind_param("i", $book_id);
            return $update->execute();
        }

        return false;
    }

    // Return a book
    public function returnBook(int $borrow_id): bool
    {
        // Get book_id from borrow record
        $stmt = $this->conn->prepare("SELECT book_fk_id FROM libraries 
        WHERE id = ?");
        $stmt->bind_param("i", $borrow_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if (!$result) {
            return false; // Borrow record not found or already returned
        }

        $book_id = $result['book_fk_id'];

        // 2. Delete borrow record
        $delete = $this->conn->prepare("DELETE FROM libraries WHERE id = ?");
        $delete->bind_param("i", $borrow_id);

        if (!$delete->execute()) {
            return false;
        }

        // Update book availability to 1 (available)
        $update = $this->conn->prepare("UPDATE books SET availability = 1 WHERE book_id = ?");
        $update->bind_param("i", $book_id);
        return $update->execute();
    }

    // Get all borrowed books (not returned yet)
    public function getAllBorrowedBooks(): array
    {
        $sql = "SELECT b.id as borrow_id, bk.title, bk.author, m.name as member_name, m.member_id
                FROM libraries b
                JOIN books bk ON b.book_fk_id = bk.book_id
                JOIN members m ON b.member_fk_id = m.member_id";

        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Get borrowed books by member
    public function getBorrowedBooksByMember(int $member_id): array
    {
        $stmt = $this->conn->prepare(
            "SELECT l.id as borrow_id, bk.title, bk.author, bk.book_id
             FROM libraries l
             JOIN books bk ON l.book_fk_id = bk.book_id
             WHERE l.member_fk_id = ?
             ORDER BY l.id DESC"
        );
        $stmt->bind_param("i", $member_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?: [];
    }
}
