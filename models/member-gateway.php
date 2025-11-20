<?php

class MemberGateway
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function insert(Member $member): bool
    {
        $sql = "INSERT INTO members (name) VALUES (?)";
        $stmt = $this->conn->prepare($sql);

        if (!$stmt) return false;

        $name = $member->getName();
        $stmt->bind_param("s", $name);
        return $stmt->execute();
    }

    public function all(): array
    {
        $result = $this->conn->query("SELECT * FROM members ORDER BY member_id DESC");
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
        $stmt = $this->conn->prepare("SELECT * FROM members WHERE member_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function update(Member $member): bool
    {
        $sql = "UPDATE members SET name = ? WHERE member_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $name = $member->getName();
        $id   = $member->getMemberID();

        $stmt->bind_param("si", $name, $id);
        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM members WHERE member_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
