<?php
class User
{
    public function __construct(private mysqli $conn) {}

    public function create(string $name, string $email, string $password, ?string $dob, ?string $pic): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (name, email, password, dob, pic) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $name, $email, $hash, $dob, $pic);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, name, email, dob, pic FROM users WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function update(int $id, string $name, string $email, ?string $dob, ?string $pic, ?string $password): bool
    {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare(
                "UPDATE users SET name = ?, email = ?, password = ?, dob = ?, pic = ? WHERE id = ?"
            );
            $stmt->bind_param('sssssi', $name, $email, $hash, $dob, $pic, $id);
        } else {
            if ($pic !== null) {
                $stmt = $this->conn->prepare("UPDATE users SET name = ?, email = ?, dob = ?, pic = ? WHERE id = ?");
                $stmt->bind_param('ssssi', $name, $email, $dob, $pic, $id);
            } else {
                $stmt = $this->conn->prepare("UPDATE users SET name = ?, email = ?, dob = ? WHERE id = ?");
                $stmt->bind_param('sssi', $name, $email, $dob, $id);
            }
        }

        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}

