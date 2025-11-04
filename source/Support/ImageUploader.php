<?php

namespace Source\Support;

use CoffeeCode\Uploader\Image;

class ImageUploader
{
    private $uploadDir;
    private $image;
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    public function __construct($uploadDir = "uploads")
    {
        try {
            error_log("[DEBUG] ImageUploader: Iniciando construtor com uploadDir: " . $uploadDir);
            
            // Descobrir o caminho base do projeto
            $currentPath = __DIR__;
            error_log("[DEBUG] ImageUploader: Current path: " . $currentPath);
            
            // Subir 2 níveis: Support -> Source -> raiz
            $basePath = dirname(__DIR__, 2);
            error_log("[DEBUG] ImageUploader: Base path: " . $basePath);
            
            $fullPath = $basePath . "/" . $uploadDir;
            error_log("[DEBUG] ImageUploader: Full path: " . $fullPath);
            
            // Verificar se o diretório existe
            if (!is_dir($fullPath)) {
                error_log("[DEBUG] ImageUploader: Diretório não existe, tentando criar");
                
                if (!mkdir($fullPath, 0755, true)) {
                    $error = "Não foi possível criar o diretório: " . $fullPath;
                    error_log("[DEBUG] ImageUploader: ERRO - " . $error);
                    throw new \Exception($error);
                }
                
                error_log("[DEBUG] ImageUploader: Diretório criado com sucesso");
            } else {
                error_log("[DEBUG] ImageUploader: Diretório já existe");
            }
            
            // Verificar permissões
            if (!is_writable($fullPath)) {
                $error = "Diretório sem permissão de escrita: " . $fullPath;
                error_log("[DEBUG] ImageUploader: ERRO - " . $error);
                throw new \Exception($error);
            }
            
            error_log("[DEBUG] ImageUploader: Diretório com permissão de escrita OK");
            
            $this->uploadDir = $fullPath;
            
            // Verificar se a classe CoffeeCode\Uploader\Image existe
            if (!class_exists('CoffeeCode\Uploader\Image')) {
                $error = "Classe CoffeeCode\Uploader\Image não encontrada";
                error_log("[DEBUG] ImageUploader: ERRO - " . $error);
                throw new \Exception($error);
            }
            
            $this->image = new Image($this->uploadDir, "images");
            error_log("[DEBUG] ImageUploader: Construtor concluído com sucesso");
            
        } catch (\Exception $e) {
            error_log("[DEBUG] ImageUploader: Exception no construtor: " . $e->getMessage());
            throw $e;
        }
    }

    public function upload($file)
    {
        try {
            error_log("[DEBUG] ImageUploader::upload: Iniciando upload");
            error_log("[DEBUG] ImageUploader::upload: Dados do arquivo: " . print_r($file, true));
            
            if (empty($file["name"])) {
                error_log("[DEBUG] ImageUploader::upload: Nome do arquivo vazio");
                return null;
            }
            
            if ($file["error"] !== UPLOAD_ERR_OK) {
                error_log("[DEBUG] ImageUploader::upload: Erro no upload: " . $file["error"]);
                return null;
            }

            // Extrair extensão original do arquivo
            $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
            error_log("[DEBUG] ImageUploader::upload: Extensão extraída: " . $extension);

            // Validar extensão
            if (!in_array($extension, self::ALLOWED_EXTENSIONS)) {
                error_log("[DEBUG] ImageUploader::upload: Extensão não permitida: " . $extension);
                return null;
            }
            
            // Gerar nome único
            $filename = uniqid(md5(time()));
            error_log("[DEBUG] ImageUploader::upload: Nome único gerado: " . $filename);
            
            // Fazer upload usando CoffeeCode
            error_log("[DEBUG] ImageUploader::upload: Chamando image->upload()");
            $uploaded = $this->image->upload($file, $filename);
            
            if (!$uploaded) {
                error_log("[DEBUG] ImageUploader::upload: image->upload() retornou false/null");
                return null;
            }
            
            error_log("[DEBUG] ImageUploader::upload: Upload retornou: " . $uploaded);
            
            // Verificar se o arquivo realmente existe
            if (!file_exists($uploaded)) {
                error_log("[DEBUG] ImageUploader::upload: Arquivo não existe após upload: " . $uploaded);
                return null;
            }

            // Renomear arquivo para adicionar extensão
            $newFilePath = $uploaded . '.' . $extension;
            if (rename($uploaded, $newFilePath)) {
                error_log("[DEBUG] ImageUploader::upload: Arquivo renomeado para: " . $newFilePath);
                $uploaded = $newFilePath;
            } else {
                error_log("[DEBUG] ImageUploader::upload: Falha ao renomear arquivo");
                return null;
            }
            
            // Calcular caminho relativo
            $basePath = dirname(__DIR__, 2);
            $relativePath = str_replace($basePath, "", $uploaded);
            
            // Garantir que comece com /
            if ($relativePath[0] !== '/') {
                $relativePath = '/' . $relativePath;
            }

            // Normalizar para o padrão uploads/images/
            $relativePath = str_replace('\\', '/', $relativePath);
            
            error_log("[DEBUG] ImageUploader::upload: Caminho relativo final: " . $relativePath);
            
            return $relativePath;
            
        } catch (\Exception $e) {
            error_log("[DEBUG] ImageUploader::upload: Exception: " . $e->getMessage());
            error_log("[DEBUG] ImageUploader::upload: Stack trace: " . $e->getTraceAsString());
            return null;
        }
    }

    public function delete($filePath)
    {
        try {
            if (empty($filePath)) {
                return false;
            }

            $basePath = dirname(__DIR__, 2);
            $fullPath = $basePath . $filePath;
            
            error_log("[DEBUG] ImageUploader::delete: Tentando deletar: " . $fullPath);
            
            if (file_exists($fullPath)) {
                $result = unlink($fullPath);
                error_log("[DEBUG] ImageUploader::delete: Resultado: " . ($result ? 'sucesso' : 'falha'));
                return $result;
            }
            
            error_log("[DEBUG] ImageUploader::delete: Arquivo não existe");
            return false;
            
        } catch (\Exception $e) {
            error_log("[DEBUG] ImageUploader::delete: Exception: " . $e->getMessage());
            return false;
        }
    }
}
?>