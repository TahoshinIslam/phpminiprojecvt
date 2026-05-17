<?php
class Testimonial
{
    public function __construct(private mysqli $conn) {}

    public function create(string $author, ?string $designation, string $message, ?string $photo): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO testimonials (author, designation, message, photo) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $author, $designation, $message, $photo);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, author, designation, message, photo FROM testimonials WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function update(int $id, string $author, ?string $designation, string $message, ?string $photo): bool
    {
        if ($photo !== null) {
            $stmt = $this->conn->prepare(
                "UPDATE testimonials SET author = ?, designation = ?, message = ?, photo = ? WHERE id = ?"
            );
            $stmt->bind_param('ssssi', $author, $designation, $message, $photo, $id);
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE testimonials SET author = ?, designation = ?, message = ? WHERE id = ?"
            );
            $stmt->bind_param('sssi', $author, $designation, $message, $id);
        }

        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}

