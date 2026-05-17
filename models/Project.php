<?php
class Project
{
    public function __construct(private mysqli $conn) {}

    public function create(string $name, ?string $client, ?string $description, ?string $image): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO projects (name, client, description, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $name, $client, $description, $image);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, name, client, description, image FROM projects WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function update(int $id, string $name, ?string $client, ?string $description, ?string $image): bool
    {
        if ($image !== null) {
            $stmt = $this->conn->prepare(
                "UPDATE projects SET name = ?, client = ?, description = ?, image = ? WHERE id = ?"
            );
            $stmt->bind_param('ssssi', $name, $client, $description, $image, $id);
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE projects SET name = ?, client = ?, description = ? WHERE id = ?"
            );
            $stmt->bind_param('sssi', $name, $client, $description, $id);
        }

        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}

