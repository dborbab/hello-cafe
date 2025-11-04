<?php

namespace Source\Models;

use Source\Core\Connect;

class Cart {
    public ?int $id;
    public int $user_id;
    public float $total;
    public string $status;
    public ?string $created_at;

    public function __construct(
        ?int $id,
        int $user_id,
        float $total,
        string $status,
        ?string $created_at = null
    ) {
        if (!is_null($id)) {
            $this->id = $id;
        }
        $this->user_id = $user_id;
        $this->total = $total;
        $this->status = $status;
        $this->created_at = $created_at ?? date("Y-m-d H:i:s");
    }

    public function getId(): ?int {
        return $this->id ?? null;
    }

    public function insert(): ?int {
        $conn = Connect::getInstance();

        $query = "INSERT INTO carts (user_id, total, status, created_at) 
                  VALUES (:user_id, :total, :status, :created_at)";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":total", $this->total);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":created_at", $this->created_at);

        try {
            $stmt->execute();
            $this->id = $conn->lastInsertId();
            return $this->id;
        } catch (\PDOException $e) {
            return null;
        }
    }

    public function update(): bool {
        if (empty($this->id)) {
            return false;
        }

        $conn = Connect::getInstance();

        $query = "UPDATE carts SET 
                    user_id = :user_id,
                    total = :total,
                    status = :status,
                    created_at = :created_at
                  WHERE id = :id";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":total", $this->total);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":created_at", $this->created_at);

        try {
            return $stmt->execute();
        } catch (\PDOException $e) {
            return false;
        }
    }

    public static function delete(int $id): bool {
        $conn = Connect::getInstance();

        try {
            $query = "DELETE FROM carts WHERE id = :id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public static function getById(int $id): ?self {
        $conn = Connect::getInstance();

        $query = "SELECT * FROM carts WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        $data = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($data) {
            return new self(
                (int)$data['id'],
                (int)$data['user_id'],
                (float)$data['total'],
                $data['status'],
                $data['created_at']
            );
        }

        return null;
    }

    public static function selectAll(): array {
        $conn = Connect::getInstance();

        $query = "SELECT * FROM carts";
        $stmt = $conn->query($query);

        $carts = [];

        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $carts[] = new self(
                (int)$data['id'],
                (int)$data['user_id'],
                (float)$data['total'],
                $data['status'],
                $data['created_at']
            );
        }

        return $carts;
    }
}
