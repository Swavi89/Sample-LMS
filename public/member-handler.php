<?php
// public/member-handler.php

require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../core/validator.php';
require_once __DIR__ . '/../models/member.php';
require_once __DIR__ . '/../models/member-gateway.php';

$db = new Database();
$conn = $db->getConnection();
$gateway = new MemberGateway($conn);
$validator = new Validator();   

$action = $_GET['action'] ?? '';

// ---------------------------------------------------------------------
// 1️⃣ ADD MEMBER
// ---------------------------------------------------------------------
if ($action === 'save') {

    header('Content-Type: application/json');

    $name = $_POST['name'] ?? '';

    // Validation
    $validator->required('name', $name, 'Name');

    if ($validator->hasErrors()) {
        echo json_encode([
            'status' => 'error',
            'errors' => $validator->getErrors()
        ]);
        exit;
    }

     $member = new Member($name);

    if ($gateway->insert($member)) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Member registered successfully.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'errors' => ['general' => ['Failed to save member']]
        ]);
    }

    exit;
}

// ---------------------------------------------------------------------
// 2️⃣ FETCH Member FOR EDIT (NEW)
// ---------------------------------------------------------------------

if ($action === 'edit') {
    header('Content-Type: application/json');

    $id = $_GET['id'] ?? '';
    $validator->required('id', $id, 'Member ID');

    if ($validator->hasErrors()) {
        echo json_encode([
            'status' => 'error',
            'errors' => $validator->getErrors()
        ]);
        exit;
    }

    $member = $gateway->find((int)$id);

    if ($member) {
        echo json_encode([
            'status' => 'success',
            'data'   => $member
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'errors' => ['general' => ['Member not found']]
        ]);
    }

    exit;
}

// ---------------------------------------------------------------------
// 2️⃣ UPDATE Member
// ---------------------------------------------------------------------
if ($action === 'update') {

    header('Content-Type: application/json');

    $id   = $_POST['member_id'] ?? '';
    $name = $_POST['name'] ?? '';

    // Validation
    $validator->required('member_id', $id, 'Member ID');
    $validator->required('name', $name, 'Name');

    if ($validator->hasErrors()) {
        echo json_encode([
            'status' => 'error',
            'errors' => $validator->getErrors()
        ]);
        exit;
    }

    $member = new Member($name);
    $member->setMemberID($id);

    if ($gateway->update($member)) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Member updated successfully.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'errors' => ['general' => ['Failed to update Member']]
        ]);
    }

    exit;
}

// ---------------------------------------------------------------------
// 3️⃣ DELETE MEMBER
// ---------------------------------------------------------------------
if ($action === 'delete') {

    header('Content-Type: application/json');

    $member_id = $_POST['member_id'] ?? '';

    $validator->required('member_id', $member_id, 'Member ID');

    if ($validator->hasErrors()) {
        echo json_encode([
            'status' => 'error',
            'errors' => $validator->getErrors()
        ]);
        exit;
    }

    if ($gateway->delete($member_id)) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Member deleted successfully.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'errors' => ['general' => ['Failed to delete Member']]
        ]);
    }

    exit;
}

// ---------------------------------------------------------------------
// 4️⃣ LIST MEMBERS (returns HTML rows for table)
// ---------------------------------------------------------------------
if ($action === 'list') {

    $members = $gateway->all();

    if (!$members) {
        echo "<tr><td colspan='4'>No members found</td></tr>";
        exit;
    }

    foreach ($members as $m) {
        echo "<tr>
                <td>{$m['member_id']}</td>
                <td>" . htmlspecialchars($m['name']) . "</td>
                <td>
                    <button class='btn btn-primary btn-sm' onclick='editMember({$m['member_id']})'><i class='fas fa-edit'></i></button>
                    <button class='btn btn-danger btn-sm' onclick='deleteMember({$m['member_id']})'><i class='fas fa-trash'></i></button>
                </td>
              </tr>";
    }

    exit;
}

// Get all members for dropdown
if ($action === 'list-dropdown') {
    header('Content-Type: application/json');
    
    $result = $conn->query("SELECT member_id, name FROM members");
    $members = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $members[] = $row;
        }
    }
    
    echo json_encode([
        'status' => 'success',
        'data' => $members
    ]);
    exit;
}

// ---------------------------------------------------------------------
echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
exit;
