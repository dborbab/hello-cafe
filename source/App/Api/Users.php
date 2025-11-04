<?php

namespace Source\App\Api;

use Source\Core\TokenJWT;
use Source\Models\User;
use Source\Support\ImageUploader;
use Source\Support\EmailTemplates;
use Source\Support\Mailer;

class Users extends Api
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getUser ()
    {
        $this->auth();

        $users = new User();
        $user = $users->selectById($this->userAuth->id);

        $this->back([
            "type" => "success",
            "message" => "Usuário autenticado",
            "user" => [
                "id" => $this->userAuth->id,
                "name" => $user->name,
                "email" => $user->email,
                "address" => $user->address,
                "photo" => property_exists($user, "photo") ? $user->photo : null

            ]
        ]);

    }

    public function tokenValidate ()
    {
        $this->auth();

        $this->back([
            "type" => "success",
            "message" => "Token válido",
            "user" => [
                "id" => $this->userAuth->id,
                "name" => $this->userAuth->name,
                "email" => $this->userAuth->email
            ]
        ]);
    }

 public function listUsers()
{
    $this->auth();

    $usersModel = new User();
    $users = $usersModel->selectAll();

    $usersArray = array_map(function ($user) {
        return [
            "id" => $user->id,
            "name" => $user->name,
            "email" => $user->email,
        ];
    }, $users);

    $this->back([
        "type" => "success",
        "message" => "Lista de usuários",
        "users" => $usersArray
    ]);
}

public function createUser(array $data): void
{
    header('Content-Type: application/json; charset=UTF-8');

    // Se vier vazio, assume $_POST
    if (empty($data)) {
        $data = $_POST;
    }

    if (
        empty($data["name"]) ||
        empty($data["email"]) ||
        empty($data["password"]) ||
        empty($data["address"])
    ) {
        $this->back([
            "type" => "error",
            "message" => "Preencha todos os campos obrigatórios!"
        ]);
        return;
    }

    // Inserir usuário
    $user = new User(
        null,
        $data["name"],
        $data["email"],
        $data["password"],
        $data["address"],
    );

    if (!$user->insert()) {
        $this->back([
            "type" => "error",
            "message" => $user->getMessage()
        ]);
        return;
    }

    // ✨ ENVIAR EMAIL DE BOAS-VINDAS
    try {
        $htmlEmail = EmailTemplates::boasVindas($data["name"]);
        Mailer::enviar(
            $data["email"], 
            'Bem-vindo ao Hello Café!', 
            $htmlEmail
        );
    } catch (\Exception $e) {
        // Log do erro, mas não falha o cadastro
        error_log("Erro ao enviar email de boas-vindas: " . $e->getMessage());
    }

    $this->back([
        "type" => "success",
        "message" => "Usuário cadastrado com sucesso!"
    ], 201);
}



   public function loginUser (array $data) {
       

    if(empty($data["email"]) || empty($data["password"])) {
        $this->back([
            "type" => "error",
            "message" => "Email e senha são obrigatórios!"
        ]);
        return;
    }

    $user = new User();

    if(!$user->login($data["email"], $data["password"])){
        $this->back([
            "type" => "error",
            "message" => $user->getMessage()
        ]);
        return;
    }

    $token = new TokenJWT();

    $this->back([
        "type" => "success",
        "message" => $user->getMessage(),
        "user" => [
            "token" => $token->create([
                "id" => $user->getId(),
                "name" => $user->getName(),
                "email" => $user->getEmail()
            ])
        ]
    ]);
}


    public function updateUser(array $data)
    {

        if(!$this->userAuth){
            $this->back([
                "type" => "error",
                "message" => "Você não pode estar aqui.."
            ]);
            return;
        }

        $user = new User(
            $this->userAuth->id,
            $data["name"],
            $data["email"],
            '',
            $data["address"]
        );

        if(!$user->update()){
            $this->back([
                "type" => "error",
                "message" => $user->getMessage()
            ]);
            return;
        }

        $this->back([
            "type" => "success",
            "message" => $user->getMessage(),
            "user" => [
                "id" => $user->getId(),
                "name" => $user->getName(),
                "email" => $user->getEmail()
            ]
        ]);

    }
 
public function updatePhoto(array $data = [])
{
    try {
        error_log("[DEBUG] updatePhoto: Iniciando método");
        
        // Verificar se existe $_FILES
        if (empty($_FILES)) {
            error_log("[DEBUG] updatePhoto: Nenhum arquivo enviado via _FILES");
            $this->back([
                "type" => "error",
                "message" => "Nenhum arquivo foi enviado"
            ]);
            return;
        }
        
        error_log("[DEBUG] updatePhoto: FILES disponíveis: " . print_r($_FILES, true));
        
        // Autenticar usuário
        $this->auth();
        error_log("[DEBUG] updatePhoto: Usuário autenticado: " . $this->userAuth->id);
        
        // Verificar se existe o campo photo
        $photo = (!empty($_FILES["photo"]["name"]) ? $_FILES["photo"] : null);
        
        if (!$photo) {
            error_log("[DEBUG] updatePhoto: Campo photo não encontrado ou vazio");
            $this->back([
                "type" => "error",
                "message" => "Por favor, envie uma foto do tipo JPG, JPEG ou PNG"
            ]);
            return;
        }
        
        error_log("[DEBUG] updatePhoto: Dados do arquivo: " . print_r($photo, true));
        
        // Verificar se houve erro no upload
        if ($photo['error'] !== UPLOAD_ERR_OK) {
            $uploadErrors = [
                UPLOAD_ERR_INI_SIZE => 'Arquivo muito grande (limite do servidor)',
                UPLOAD_ERR_FORM_SIZE => 'Arquivo muito grande (limite do formulário)',
                UPLOAD_ERR_PARTIAL => 'Upload incompleto',
                UPLOAD_ERR_NO_FILE => 'Nenhum arquivo enviado',
                UPLOAD_ERR_NO_TMP_DIR => 'Diretório temporário não encontrado',
                UPLOAD_ERR_CANT_WRITE => 'Erro de escrita no disco',
                UPLOAD_ERR_EXTENSION => 'Upload bloqueado por extensão'
            ];
            
            $errorMessage = $uploadErrors[$photo['error']] ?? 'Erro desconhecido no upload';
            error_log("[DEBUG] updatePhoto: Erro no upload: " . $errorMessage);
            
            $this->back([
                "type" => "error",
                "message" => $errorMessage
            ]);
            return;
        }
        
        // Verificar se o arquivo existe no sistema
        if (!file_exists($photo['tmp_name'])) {
            error_log("[DEBUG] updatePhoto: Arquivo temporário não existe: " . $photo['tmp_name']);
            $this->back([
                "type" => "error",
                "message" => "Arquivo temporário não encontrado"
            ]);
            return;
        }
        
        // Verificar MIME type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $photo['tmp_name']);
        finfo_close($finfo);
        
        error_log("[DEBUG] updatePhoto: MIME type detectado: " . $mimeType);
        
        if (!in_array($mimeType, $allowedTypes)) {
            error_log("[DEBUG] updatePhoto: MIME type não permitido: " . $mimeType);
            $this->back([
                "type" => "error",
                "message" => "Formato de imagem inválido. Use apenas JPG, JPEG ou PNG. Detectado: " . $mimeType
            ]);
            return;
        }
        
        // Verificar tamanho
        if ($photo['size'] > 5 * 1024 * 1024) {
            error_log("[DEBUG] updatePhoto: Arquivo muito grande: " . $photo['size'] . " bytes");
            $this->back([
                "type" => "error", 
                "message" => "Arquivo muito grande. Tamanho máximo: 5MB"
            ]);
            return;
        }
        
        // Tentar criar o uploader
        error_log("[DEBUG] updatePhoto: Tentando criar ImageUploader");
        
        try {
            $imageUploader = new \Source\Support\ImageUploader();
            error_log("[DEBUG] updatePhoto: ImageUploader criado com sucesso");
        } catch (\Exception $e) {
            error_log("[DEBUG] updatePhoto: Erro ao criar ImageUploader: " . $e->getMessage());
            $this->back([
                "type" => "error",
                "message" => "Erro ao inicializar uploader: " . $e->getMessage()
            ]);
            return;
        }
        
        // Tentar fazer upload
        error_log("[DEBUG] updatePhoto: Tentando fazer upload");
        $upload = $imageUploader->upload($photo);
        
        if (!$upload) {
            error_log("[DEBUG] updatePhoto: Upload falhou, retornou: " . var_export($upload, true));
            $this->back([
                "type" => "error",
                "message" => "Erro ao fazer upload da foto"
            ]);
            return;
        }
        
        error_log("[DEBUG] updatePhoto: Upload bem-sucedido: " . $upload);
        
        // Tentar atualizar no banco
        error_log("[DEBUG] updatePhoto: Tentando atualizar no banco");
        $user = new User(
            id: $this->userAuth->id,
            photo: $upload
        );
        
        if (!$user->updatePhoto()) {
            error_log("[DEBUG] updatePhoto: Erro ao atualizar no banco: " . $user->getMessage());
            
            // Tentar remover arquivo enviado
            $fullPath = dirname(__DIR__, 2) . $upload;
            if (file_exists($fullPath)) {
                @unlink($fullPath);
                error_log("[DEBUG] updatePhoto: Arquivo removido após erro: " . $fullPath);
            }
            
            $this->back([
                "type" => "error",
                "message" => $user->getMessage()
            ]);
            return;
        }
        
        error_log("[DEBUG] updatePhoto: Sucesso completo");
        
        $this->back([
            "type" => "success",
            "message" => $user->getMessage(),
            "user" => [
                "id" => $this->userAuth->id,
                "photo" => $upload
            ]
        ]);
        
    } catch (\Exception $e) {
        error_log("[DEBUG] updatePhoto: Exception capturada: " . $e->getMessage());
        error_log("[DEBUG] updatePhoto: Stack trace: " . $e->getTraceAsString());
        
        $this->back([
            "type" => "error",
            "message" => "Erro interno: " . $e->getMessage()
        ]);
    } catch (\Error $e) {
        error_log("[DEBUG] updatePhoto: Error capturado: " . $e->getMessage());
        error_log("[DEBUG] updatePhoto: Stack trace: " . $e->getTraceAsString());
        
        $this->back([
            "type" => "error",
            "message" => "Erro fatal: " . $e->getMessage()
        ]);
    }
}
    public function setPassword(array $data)
    {
        if(!$this->userAuth){
            $this->back([
                "type" => "error",
                "message" => "Você não pode estar aqui.."
            ]);
            return;
        }

        $user = new User($this->userAuth->id);

        if(!$user->updatePassword($data["password"],$data["newPassword"],$data["confirmNewPassword"])){
            $this->back([
                "type" => "error",
                "message" => $user->getMessage()
            ]);
            return;
        }

        $this->back([
            "type" => "success",
            "message" => $user->getMessage()
        ]);
    }

    public function deleteUser(array $data)
{
    $this->auth();

    if (empty($data["id"])) {
        $this->back([
            "type" => "error",
            "message" => "ID do usuário não informado"
        ]);
        return;
    }

    $deleted = User::deleteById((int)$data["id"]);

    if (!$deleted) {
        $this->back([
            "type" => "error",
            "message" => "Usuário não pôde ser deletado"
        ]);
        return;
    }

    $this->back([
        "type" => "success",
        "message" => "Usuário deletado com sucesso"
    ]);
}


}