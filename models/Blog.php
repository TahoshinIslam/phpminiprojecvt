<?php
class Blog
{
    public function __construct(private mysqli $conn) {}

    public function create(string $title, string $content, ?string $image): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO blogs (title, content, image) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $title, $content, $image);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, title, content, image FROM blogs WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function update(int $id, string $title, string $content, ?string $image): bool
    {
        if ($image !== null) {
            $stmt = $this->conn->prepare("UPDATE blogs SET title = ?, content = ?, image = ? WHERE id = ?");
            $stmt->bind_param('sssi', $title, $content, $image, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE blogs SET title = ?, content = ? WHERE id = ?");
            $stmt->bind_param('ssi', $title, $content, $id);
        }
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM blogs WHERE id = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}

