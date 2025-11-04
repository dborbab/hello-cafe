<?php

namespace Source\Models;

use Source\Core\Connect;

class ProductImage
{
    private const IMAGE_DIR = 'uploads/';

    public ?int $id;
    public ?int $product_id;
    public ?string $image_path;

    public function __construct(?int $id = null, ?int $product_id = null, ?string $image_path = null)
    {
        $this->id = $id;
        $this->product_id = $product_id;
        $this->image_path = $image_path ? $this->normalizePath($image_path) : null;
    }

    /**
     * Normaliza o caminho para sempre ter o formato uploads/images/
     */
    private function normalizePath(string $path): string
    {
        // Remove barras iniciais
        $path = ltrim($path, '/\\');

        // Remove o prefixo se já existir
        $path = preg_replace('#^uploads/images/?#', '', $path);

        // Retorna padronizado
        return self::IMAGE_DIR . ltrim($path, '/');
    }

    public function insert(): ?int
    {
        $conn = Connect::getInstance();

        $query = "INSERT INTO product_images (product_id, image_path) VALUES (:product_id, :image_path)";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->bindParam(":image_path", $this->image_path);

        try {
            $stmt->execute();
            $this->id = $conn->lastInsertId();
            return $this->id;
        } catch (\PDOException $e) {
            return null;
        }
    }

    public static function getByProduct(int $product_id): array
    {
        $conn = Connect::getInstance();
        $query = "SELECT * FROM product_images WHERE product_id = :product_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":product_id", $product_id);
        $stmt->execute();

        $images = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $images[] = new self((int)$row["id"], (int)$row["product_id"], $row["image_path"]);
        }

        return $images;
    }

    public static function deleteByProduct(int $product_id): bool
    {
        $conn = Connect::getInstance();
        $query = "DELETE FROM product_images WHERE product_id = :product_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":product_id", $product_id);
        return $stmt->execute();
    }

    public static function delete(int $id): bool
    {
        $conn = Connect::getInstance();
        $query = "DELETE FROM product_images WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}