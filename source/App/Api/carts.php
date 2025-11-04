<?php

namespace Source\App\Api;

use Source\Models\Cart;

class Carts extends Api
{
    public function __construct()
    {
        parent::__construct();
    }

    public function listCarts()
    {
        $this->auth();

        $carts = Cart::selectAll();

        $cartsArray = array_map(function ($cart) {
            return [
                "id" => $cart->getId(),
                "user_id" => $cart->user_id,
                "total" => $cart->total,
                "status" => $cart->status,
                "created_at" => $cart->created_at
            ];
        }, $carts);

        $this->back([
            "type" => "success",
            "message" => "Lista de carrinhos",
            "carts" => $cartsArray
        ]);
    }

    public function createCart(array $data = []): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        $this->auth();

        if (empty($data)) {
            $data = json_decode(file_get_contents("php://input"), true) ?? [];
        }

        if (
            !isset($data["total"]) ||
            empty($data["status"])
        ) {
            $this->back([
                "type" => "error",
                "message" => "Preencha todos os campos obrigatórios!"
            ]);
            return;
        }

        $cart = new Cart(
            null,
            $this->userAuth->id,   // usuário autenticado
            (float)$data["total"],
            $data["status"]
        );

        $insert = $cart->insert();

        if (!$insert) {
            $this->back([
                "type" => "error",
                "message" => "Erro ao cadastrar carrinho"
            ]);
            return;
        }

        $this->back([
            "type" => "success",
            "message" => "Carrinho criado com sucesso!",
            "cart_id" => $insert
        ], 201);
    }

    public function getById(array $data)
    {
        $this->auth();

        if (empty($data["id"])) {
            $this->back([
                "type" => "error",
                "message" => "ID do carrinho não informado"
            ]);
            return;
        }

        $cart = Cart::getById((int)$data["id"]);

        if (!$cart) {
            $this->back([
                "type" => "error",
                "message" => "Carrinho não encontrado"
            ]);
            return;
        }

        $this->back([
            "type" => "success",
            "cart" => [
                "id" => $cart->getId(),
                "user_id" => $cart->user_id,
                "total" => $cart->total,
                "status" => $cart->status,
                "created_at" => $cart->created_at
            ]
        ]);
    }

    public function deleteById(array $data)
    {
        $this->auth();

        if (empty($data["id"])) {
            $this->back([
                "type" => "error",
                "message" => "ID do carrinho não informado"
            ]);
            return;
        }

        $deleted = Cart::delete((int)$data["id"]);

        if (!$deleted) {
            $this->back([
                "type" => "error",
                "message" => "Carrinho não pôde ser deletado"
            ]);
            return;
        }

        $this->back([
            "type" => "success",
            "message" => "Carrinho deletado com sucesso"
        ]);
    }

    public function updateCart(array $data)
    {
        $this->auth();

        if (empty($data["id"])) {
            $this->back([
                "type" => "error",
                "message" => "ID do carrinho não informado"
            ]);
            return;
        }

        $cart = new Cart(
            (int)$data["id"],
            $this->userAuth->id,
            (float)$data["total"],
            $data["status"],
            $data["created_at"] ?? null
        );

        if (!$cart->update()) {
            $this->back([
                "type" => "error",
                "message" => "Erro ao atualizar carrinho"
            ]);
            return;
        }

        $this->back([
            "type" => "success",
            "message" => "Carrinho atualizado com sucesso"
        ]);
    }
}
