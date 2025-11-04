<?php

// Inicia o buffer de saída e configura tratamento de erros
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Log personalizado para debug
function debugLog($message) {
    error_log("[DEBUG] " . $message);
}

require __DIR__ . "/../vendor/autoload.php";

// Headers CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    ob_end_clean();
    exit();
}

use CoffeeCode\Router\Router;

debugLog("Iniciando router. Método: " . $_SERVER['REQUEST_METHOD'] . " URI: " . $_SERVER['REQUEST_URI']);

$route = new Router(url(), ":");
$route->namespace("Source\App\Api");

/* USERS */
$route->group("/users");
$route->get("/", "Users:listUsers");
$route->post("/create", "Users:createUser");
$route->get("/me", "Users:getUser");
$route->post("/login", "Users:loginUser");
$route->put("/update", "Users:updateUser");
$route->post("/photo", "Users:updatePhoto");
$route->get("/photo", "Users:getPhoto");
$route->post("/set-password", "Users:setPassword");
$route->get("/token-validate", "Users:tokenValidate");
$route->delete("/delete/{id}", "Users:deleteUser");
$route->group(null);

/* ENTERPRISES */
$route->group("/enterprises");
$route->get("/", "Enterprises:listEnterprises");
$route->post("/createEnterprise", "Enterprises:createEnterprise");
$route->get("/me", "Enterprises:getEnterprise");
$route->post("/login", "Enterprises:loginEnterprise");
$route->put("/update", "Enterprises:updateEnterprise");
$route->post("/photo", "Enterprises:updatePhoto");
$route->get("/photo", "Enterprises:getPhoto");
$route->post("/set-password", "Enterprises:setPassword");
$route->get("/token-validate", "Enterprises:tokenValidate");
$route->delete("/delete/{id}", "Enterprises:deleteEnterprise");
$route->group(null);

/* PRODUCTS */
$route->group("/products");
$route->get("/", "Products:listProducts");
$route->get("/{id}", "Products:getById");
$route->post("/create", "Products:createProduct");
$route->delete("/{id}", "Products:delete");
$route->put("/{id}", "Products:updateProduct");
$route->get("/", "Products:read");
$route->get("/{id}", "Products:readById");
$route->post("/", "Products:create");

$route->group(null);

/* CARTS */
$route->group("/carts");
$route->get("/", "Carts:listCarts");
$route->get("/{id}", "Carts:getById");
$route->post("/create", "Carts:createCarts");
$route->delete("/{id}", "Carts:deleteById");
$route->put("/{id}", "Carts:updateCarts");
$route->group(null);

/* PASSWORD RECOVERY */
$route->group("/password");
$route->post("/recuperar", "PasswordController:recuperar");
$route->post("/validar-token", "PasswordController:validarToken");
$route->post("/redefinir", "PasswordController:redefinir");
$route->group(null);

/* SERVICES */
$route->group("/services");
$route->get("/service/{serviceId}", "Services:getById");
$route->post("/service", "Services:insert");
$route->delete("/service/{serviceId}", "Services:delete");
$route->put("/service/{serviceId}/name/{name}/description/{description}", "Services:update");
$route->get("/list-by-category/category/{categoryId}", "Services:listByCategory");
$route->group(null);

$route->group("/verification");
$route->post("/enviar-codigo", "VerificationController:enviarCodigo");
$route->post("/validar-codigo", "VerificationController:validarCodigo");
$route->post("/reenviar-codigo", "VerificationController:reenviarCodigo");
$route->group(null);

/* SERVICES CATEGORIES */
$route->group("/services-categories");
$route->post("/", "ServicesCategories:insert");
$route->get("/", "ServicesCategories:getCategory");
$route->put("/", "ServicesCategories:update");
$route->delete("/", "ServicesCategories:remove");
$route->group(null);

try {
    debugLog("Tentando fazer dispatch da rota");
    $route->dispatch();
    debugLog("Dispatch concluído com sucesso");
} catch (Exception $e) {
    debugLog("Erro no dispatch: " . $e->getMessage());
    debugLog("Stack trace: " . $e->getTraceAsString());
    
    http_response_code(500);
    echo json_encode([
        "type" => "error",
        "message" => "Erro interno: " . $e->getMessage(),
        "debug" => [
            "file" => $e->getFile(),
            "line" => $e->getLine(),
            "trace" => $e->getTraceAsString()
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    ob_end_flush();
    exit();
} catch (Error $e) {
    debugLog("Erro fatal: " . $e->getMessage());
    debugLog("Stack trace: " . $e->getTraceAsString());
    
    http_response_code(500);
    echo json_encode([
        "type" => "error", 
        "message" => "Erro fatal: " . $e->getMessage(),
        "debug" => [
            "file" => $e->getFile(),
            "line" => $e->getLine()
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    ob_end_flush();
    exit();
}

/* ERROR REDIRECT */
if ($route->error()) {
    debugLog("Rota não encontrada: " . $_SERVER['REQUEST_URI']);
    http_response_code(404);
    echo json_encode([
        "type" => "error",
        "message" => "Endpoint não encontrado: " . $_SERVER['REQUEST_URI'],
        "method" => $_SERVER['REQUEST_METHOD'],
        "uri" => $_SERVER['REQUEST_URI']
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}



ob_end_flush();