<?php
// public/library-handler.php

require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../core/validator.php';
require_once __DIR__ . '/../models/library-gateway.php';

$db = new Database();
$conn = $db->getConnection();
$gateway = new LibraryGateway($conn);
$validator = new Validator();

$action = $_GET['action'] ?? '';

// ---------------------------------------------------------------------
// 1️⃣ BORROW BOOK
// ---------------------------------------------------------------------
if ($action === 'borrow') {
    header('Content-Type: application/json');

    $member_id = $_POST['member_id'] ?? '';
    $book_id = $_POST['book_id'] ?? '';

    // Validation
    $validator->required('member_id', $member_id, 'Member');
    $validator->required('book_id', $book_id, 'Book');

    if ($validator->hasErrors()) {
        echo json_encode([
            'status' => 'error',
            'errors' => $validator->getErrors()
        ]);
        exit;
    }

    if ($gateway->borrowBook((int)$member_id, (int)$book_id)) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Book borrowed successfully.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'errors' => ['general' => ['Book is not available or borrow failed']]
        ]);
    }

    exit;
}

// ---------------------------------------------------------------------
// 2️⃣ RETURN BOOK
// ---------------------------------------------------------------------
if ($action === 'return') {
    header('Content-Type: application/json');

    $borrow_id = $_POST['borrow_id'] ?? '';

    $validator->required('borrow_id', $borrow_id, 'Borrow ID');

    if ($validator->hasErrors()) {
        echo json_encode([
            'status' => 'error',
            'errors' => $validator->getErrors()
        ]);
        exit;
    }

    if ($gateway->returnBook((int)$borrow_id)) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Book returned successfully.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'errors' => ['general' => ['Book return failed or already returned']]
        ]);
    }

    exit;
}

// ---------------------------------------------------------------------
// 3️⃣ LIST BORROWED BOOKS (HTML Table Rows)
// ---------------------------------------------------------------------
if ($action === 'list') {
    $borrows = $gateway->getAllBorrowedBooks();

    if (!$borrows) {
        echo "<tr><td colspan='6' class='text-center'>No borrowed books</td></tr>";
        exit;
    }

    foreach ($borrows as $b) {
        echo "<tr>
                <td>{$b['borrow_id']}</td>
                <td>" . htmlspecialchars($b['member_name']) . "</td>
                <td>" . htmlspecialchars($b['title']) . "</td>
                <td>
                    <button class='btn btn-success btn-sm' onclick='returnBook({$b['borrow_id']})'>
                        <i class='fas fa-undo'></i> Return
                    </button>
                </td>
              </tr>";
    }

    exit;
}

// ---------------------------------------------------------------------
echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
exit;
