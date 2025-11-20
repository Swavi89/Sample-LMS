<?php
// public/book-handler.php

require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../core/validator.php';
require_once __DIR__ . '/../models/Book.php';
require_once __DIR__ . '/../models/book-gateway.php';

$db = new Database();
$conn = $db->getConnection();
$gateway = new BookGateway($conn);
$validator = new Validator();   

$action = $_GET['action'] ?? '';

// ---------------------------------------------------------------------
// 1️⃣ ADD NEW BOOK
// ---------------------------------------------------------------------
if ($action === 'save') {

    header('Content-Type: application/json');

    $title  = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';

    // Validation
    $validator->required('title', $title, 'Title');
    $validator->required('author', $author, 'Author');

    if ($validator->hasErrors()) {
        echo json_encode([
            'status' => 'error',
            'errors' => $validator->getErrors()
        ]);
        exit;
    }

    $book = new Book($title, $author);

    if ($gateway->insert($book)) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Book added successfully.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'errors' => ['general' => ['Failed to save book']]
        ]);
    }

    exit;
}

// ---------------------------------------------------------------------
// 2️⃣ FETCH BOOK FOR EDIT (NEW)
// ---------------------------------------------------------------------

if ($action === 'edit') {
    header('Content-Type: application/json');

    $id = $_GET['id'] ?? '';
    $validator->required('id', $id, 'Book ID');

    if ($validator->hasErrors()) {
        echo json_encode([
            'status' => 'error',
            'errors' => $validator->getErrors()
        ]);
        exit;
    }

    $book = $gateway->find((int)$id);

    if ($book) {
        echo json_encode([
            'status' => 'success',
            'data'   => $book
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'errors' => ['general' => ['Book not found']]
        ]);
    }

    exit;
}

// ---------------------------------------------------------------------
// 2️⃣ UPDATE BOOK
// ---------------------------------------------------------------------
if ($action === 'update') {

    header('Content-Type: application/json');

    $book_id = $_POST['book_id'] ?? '';
    $title  = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';

    // Validation
    $validator->required('book_id', $book_id, 'Book ID');
    $validator->required('title', $title, 'Title');
    $validator->required('author', $author, 'Author');

    if ($validator->hasErrors()) {
        echo json_encode([
            'status' => 'error',
            'errors' => $validator->getErrors()
        ]);
        exit;
    }

    $book = new Book($title, $author);
    $book->setBookId((int)$book_id);

    if ($gateway->update($book)) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Book updated successfully.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'errors' => ['general' => ['Failed to update book']]
        ]);
    }

    exit;
}

// ---------------------------------------------------------------------
// 3️⃣ DELETE BOOK
// ---------------------------------------------------------------------
if ($action === 'delete') {

    header('Content-Type: application/json');

    $book_id = $_POST['book_id'] ?? '';

    $validator->required('book_id', $book_id, 'Book ID');

    if ($validator->hasErrors()) {
        echo json_encode([
            'status' => 'error',
            'errors' => $validator->getErrors()
        ]);
        exit;
    }

    if ($gateway->delete($book_id)) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Book deleted successfully.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'errors' => ['general' => ['Failed to delete book']]
        ]);
    }

    exit;
}

// ---------------------------------------------------------------------
// 4️⃣ LIST BOOKS (returns HTML rows for table)
// ---------------------------------------------------------------------
if ($action === 'list') {

    $books = $gateway->all();

    if (!$books) {
        echo "<tr><td colspan='4'>No books found</td></tr>";
        exit;
    }

    foreach ($books as $b) {
        echo "<tr>
                <td>{$b['book_id']}</td>
                <td>" . htmlspecialchars($b['title']) . "</td>
                <td>" . htmlspecialchars($b['author']) . "</td>
                <td>
                    <button class='btn btn-primary btn-sm' onclick='editBook({$b['book_id']})'><i class='fas fa-edit'></i></button>
                    <button class='btn btn-danger btn-sm' onclick='deleteBook({$b['book_id']})'><i class='fas fa-trash'></i></button>
                </td>
              </tr>";
    }

    exit;
}

// Get available books for dropdown
if ($action === 'list-dropdown') {
    header('Content-Type: application/json');
    
    $result = $conn->query("SELECT book_id, title, author FROM books WHERE availability = 1");
    $books = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $books[] = $row;
        }
    }
    
    echo json_encode([
        'status' => 'success',
        'data' => $books
    ]);
    exit;
}

// ---------------------------------------------------------------------
echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
exit;
