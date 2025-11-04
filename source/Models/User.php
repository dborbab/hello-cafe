<?php

namespace Source\Models;

use PDOException;
use Source\Core\Connect;
use Source\Core\Model;

class User extends Model {
    private $id;
    private $name;
    private $email;
    private $password;
    private $address;
    private $photo;
    private $message;
    
    // Campos para recuperação de senha
    private $token_recuperacao;
    private $token_expira;

    public function __construct(
        int $id = null,
        string $name = null,
        string $email = null,
        string $password = null,
        string $address = null,
        string $photo = null
    )
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->address = $address;
        $this->photo = $photo;
        $this->entity = "users";
    }
 
    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): void
    {
        $this->address = $address;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): void
    {
        $this->photo = $photo;
    }

    public function getTokenRecuperacao(): ?string
    {
        return $this->token_recuperacao;
    }

    public function setTokenRecuperacao(?string $token): void
    {
        $this->token_recuperacao = $token;
    }

    public function getTokenExpira(): ?string
    {
        return $this->token_expira;
    }

    public function setTokenExpira(?string $expira): void
    {
        $this->token_expira = $expira;
    }

    /**
     * Busca usuário por e-mail
     * @param string $email
     * @return User|null
     */
    public static function findByEmail(string $email): ?User
    {
        $conn = Connect::getInstance();
        $query = "SELECT * FROM users WHERE email = :email";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        $user = new User();
        $user->setId($result['id']);
        $user->setName($result['name']);
        $user->setEmail($result['email']);
        $user->setPassword($result['password']);
        $user->setAddress($result['address'] ?? null);
        $user->setPhoto($result['photo'] ?? null);
        $user->setTokenRecuperacao($result['token_recuperacao'] ?? null);
        $user->setTokenExpira($result['token_expira'] ?? null);

        return $user;
    }

    /**
     * Busca usuário por token de recuperação
     * @param string $token
     * @return User|null
     */
    public static function findByToken(string $token): ?User
    {
        $conn = Connect::getInstance();
        $query = "SELECT * FROM users WHERE token_recuperacao = :token";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        $user = new User();
        $user->setId($result['id']);
        $user->setName($result['name']);
        $user->setEmail($result['email']);
        $user->setPassword($result['password']);
        $user->setAddress($result['address'] ?? null);
        $user->setPhoto($result['photo'] ?? null);
        $user->setTokenRecuperacao($result['token_recuperacao'] ?? null);
        $user->setTokenExpira($result['token_expira'] ?? null);

        return $user;
    }

    /**
     * Verifica se o token ainda é válido
     * @return bool
     */
    public function isTokenValid(): bool
    {
        if (!$this->token_expira) {
            return false;
        }
        return strtotime($this->token_expira) >= time();
    }

    /**
     * Salva o token de recuperação
     * @return bool
     */
    public function saveRecoveryToken(): bool
    {
        $conn = Connect::getInstance();
        $query = "UPDATE users 
                  SET token_recuperacao = :token, token_expira = :expira 
                  WHERE id = :id";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":token", $this->token_recuperacao);
        $stmt->bindParam(":expira", $this->token_expira);
        $stmt->bindParam(":id", $this->id);

        try {
            $stmt->execute();
            return true;
        } catch (PDOException $exception) {
            $this->message = "Erro ao salvar token: {$exception->getMessage()}";
            return false;
        }
    }

    /**
     * Redefine a senha e limpa tokens
     * @param string $newPassword
     * @return bool
     */
    public function resetPassword(string $newPassword): bool
    {
        $conn = Connect::getInstance();
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $query = "UPDATE users 
                  SET password = :password, 
                      token_recuperacao = NULL, 
                      token_expira = NULL 
                  WHERE id = :id";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":id", $this->id);

        try {
            $stmt->execute();
            $this->message = "Senha redefinida com sucesso!";
            return true;
        } catch (PDOException $exception) {
            $this->message = "Erro ao redefinir senha: {$exception->getMessage()}";
            return false;
        }
    }

    public function insert(): ?int
    {
        $conn = Connect::getInstance();

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->message = "E-mail inválido!";
            return false;
        }

        $query = "SELECT * FROM users WHERE email = :email";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $this->message = "E-mail já cadastrado!";
            return false;
        }

        $this->password = password_hash($this->password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (name, email, password, address, photo) 
                  VALUES (:name, :email, :password, :address, :photo)";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":photo", $this->photo);

        try {
            $stmt->execute();
            return $conn->lastInsertId();
        } catch (PDOException $exception) {
            $this->message = "Erro ao cadastrar: {$exception->getMessage()}";
            return false;
        }
    }

    public function login(string $email, string $password): bool
    {
        $query = "SELECT * FROM users WHERE email = :email";
        $conn = Connect::getInstance();
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$result) {
            $this->message = "E-mail não cadastrado!";
            return false;
        }

        if (!password_verify($password, $result['password'])) {
            $this->message = "Senha incorreta!";
            return false;
        }

        $this->setId($result['id']);
        $this->setName($result['name']);
        $this->setEmail($result['email']);

        $this->message = "Usuário logado com sucesso!";

        return true;
    }

    public function update(): bool
    {
        $conn = Connect::getInstance();

        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            $this->message = "E-mail inválido!";
            return false;
        }

        $query = "SELECT * FROM users WHERE email LIKE :email AND id != :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        if($stmt->rowCount() == 1) {
            $this->message = "E-mail já cadastrado!";
            return false; 
        }

        $query = "UPDATE users 
                  SET name = :name, email = :email, address = :address
                  WHERE id = :id";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":id", $this->id);

        try {
            $stmt->execute();
            $this->message = "Usuário atualizado com sucesso!";
            return true;
        } catch (PDOException $exception) {
            $this->message = "Erro ao atualizar: {$exception->getMessage()}";
            return false;
        }
    }

    public function updatePassword(string $password, string $newPassword, string $confirmNewPassword): bool
    {
        $query = "SELECT * FROM users WHERE id = :id";
        $conn = Connect::getInstance();
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$result) {
            $this->message = "Usuário não encontrado!";
            return false;
        }

        if (!password_verify($password, $result['password'])) {
            $this->message = "Senha incorreta!";
            return false;
        }

        if ($newPassword !== $confirmNewPassword) {
            $this->message = "As senhas não conferem!";
            return false;
        }

        $newPasswordHashed = password_hash($newPassword, PASSWORD_DEFAULT);

        $query = "UPDATE users SET password = :password WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":password", $newPasswordHashed);
        $stmt->bindParam(":id", $this->id);

        try {
            $stmt->execute();
            $this->message = "Senha atualizada com sucesso!";
            return true;
        } catch (PDOException $exception) {
            $this->message = "Erro ao atualizar: {$exception->getMessage()}";
            return false;
        }
    }

    public function updatePhoto(): bool
    {
        $query = "SELECT photo FROM users WHERE id = :id";
        $stmt = Connect::getInstance()->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!empty($result['photo'])) {
            @unlink(__DIR__ . "/../../{$result['photo']}");
        }

        $query = "UPDATE users 
                  SET photo = :photo 
                  WHERE id = :id";

        $stmt = Connect::getInstance()->prepare($query);
        $stmt->bindParam(":photo", $this->photo);
        $stmt->bindParam(":id", $this->id);

        try {
            $stmt->execute();
            $this->message = "Foto atualizada com sucesso!";
            return true;
        } catch (PDOException $exception) {
            $this->message = "Erro ao atualizar: {$exception->getMessage()}";
            return false;
        }
    }

    public static function deleteById(int $id): bool
    {
        $conn = Connect::getInstance();

        try {
            $query = "DELETE FROM users WHERE id = :id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        } catch (\PDOException $exception) {
            return false;
        }
    }

    public function selectById(int $id): ?object
    {
        $conn = Connect::getInstance();
        $query = "SELECT * FROM users WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_OBJ) ?: null;
    }

    public function selectAll(): array
    {
        $conn = Connect::getInstance();
        $query = "SELECT * FROM users";
        $stmt = $conn->query($query);
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }
}