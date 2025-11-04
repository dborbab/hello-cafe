<?php

namespace Source\App\Api;

use Source\Models\Product;
use Source\Models\ProductImage;
use Source\Support\MyImageUploader;

class Products extends Api
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Monta a URL completa da imagem com base no domínio atual
     */
    private function buildImageUrl(string $path): string
    {
        $path = ltrim($path, '/');

        // Se já for uma URL completa, retorna direto
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        error_log("[buildImageUrl] Path: " . $path);
        
        return $protocol . $host . '/' . $path;
    }

    /**
     * GET /products - Lista todos os produtos com imagens
     */
    public function read(): void
    {
        $products = Product::selectAll();
        $list = [];

        foreach ($products as $product) {
            $images = $product->getImages();
            $imagePaths = array_map(fn($img) => $this->buildImageUrl($img->image_path), $images);

            $list[] = [
                "id" => $product->id,
                "vendor_id" => $product->vendorId,
                "name" => $product->name,
                "description" => $product->description,
                "price" => $product->price,
                "stock" => $product->stock,
                "category_id" => $product->category_id,
                "images" => $imagePaths
            ];
        }

        $this->back([
            "type" => "success",
            "products" => $list
        ]);
    }

    /**
     * GET /products/{id} - Retorna um produto específico
     */
    public function readById(array $data): void
    {
        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        if (!$id) {
            $this->back(["type" => "error", "message" => "ID inválido"], 400);
            return;
        }

        $product = Product::getById($id);

        if (!$product) {
            $this->back(["type" => "error", "message" => "Produto não encontrado"], 404);
            return;
        }

        $images = $product->getImages();
        $imagePaths = array_map(fn($img) => $this->buildImageUrl($img->image_path), $images);

        $this->back([
            "type" => "success",
            "product" => [
                "id" => $product->id,
                "vendor_id" => $product->vendorId,
                "name" => $product->name,
                "description" => $product->description,
                "price" => $product->price,
                "stock" => $product->stock,
                "category_id" => $product->category_id,
                "images" => $imagePaths
            ]
        ]);
    }

    /**
     * POST /products - Cria novo produto com múltiplas imagens
     */
    public function create($data): void
    {
        $this->auth();

        $product = new Product(
            null,
            $this->userAuth->id ?? null,
            $data["name"] ?? null,
            $data["description"] ?? null,
            (float) ($data["price"] ?? 0),
            (int) ($data["stock"] ?? 0),
            null,
            (int) ($data["category_id"] ?? 0)
        );

        $productId = $product->insert();

        if (!$productId) {
            $this->back(["type" => "error", "message" => "Falha ao cadastrar produto"], 400);
            return;
        }

        // Upload múltiplas imagens
        if (!empty($_FILES["photos"]["name"][0])) {
            try {
                foreach ($_FILES["photos"]["tmp_name"] as $key => $tmpName) {
                    $file = [
                        "name" => $_FILES["photos"]["name"][$key],
                        "type" => $_FILES["photos"]["type"][$key],
                        "tmp_name" => $_FILES["photos"]["tmp_name"][$key],
                        "error" => $_FILES["photos"]["error"][$key],
                        "size" => $_FILES["photos"]["size"][$key],
                    ];

                    // Validar arquivo
                    $validation = MyImageUploader::validate($file);
                    if (!$validation["valid"]) {
                        error_log("Validação falhou: " . $validation["message"]);
                        continue;
                    }

                    // Fazer upload
                    $path = MyImageUploader::upload($file);

                    if ($path) {
                        $image = new ProductImage(null, $productId, $path);
                        $image->insert();
                        error_log("Imagem salva: " . $path);
                    }
                }
            } catch (\Exception $e) {
                error_log("Erro upload imagens: " . $e->getMessage());
            }
        }

        $this->back([
            "type" => "success",
            "message" => "Produto cadastrado com sucesso!",
            "product_id" => $productId
        ]);
    }

    /**
     * PUT /products/{id} - Atualiza produto
     */
    public function update(array $data): void
    {
        $this->auth();

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        if (!$id) {
            $this->back(["type" => "error", "message" => "ID inválido"], 400);
            return;
        }

        $product = new Product(
            $id,
            $this->userAuth->id ?? null,
            $data["name"] ?? null,
            $data["description"] ?? null,
            (float) ($data["price"] ?? 0),
            (int) ($data["stock"] ?? 0),
            null,
            (int) ($data["category_id"] ?? 0)
        );

        if (!$product->update()) {
            $this->back(["type" => "error", "message" => "Erro ao atualizar"], 400);
            return;
        }

        $this->back(["type" => "success", "message" => "Produto atualizado"]);
    }

    /**
     * DELETE /products/{id} - Deleta produto e imagens
     */
    public function delete(array $data): void
    {
        $this->auth();

        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        if (!$id) {
            $this->back(["type" => "error", "message" => "ID inválido"], 400);
            return;
        }

        // Buscar imagens para deletar os arquivos
        $images = ProductImage::getByProduct($id);
        foreach ($images as $image) {
            MyImageUploader::delete($image->image_path);
        }

        // Deletar registros do banco
        ProductImage::deleteByProduct($id);

        if (Product::delete($id)) {
            $this->back(["type" => "success", "message" => "Produto deletado"]);
        } else {
            $this->back(["type" => "error", "message" => "Erro ao deletar"], 400);
        }
    }
}