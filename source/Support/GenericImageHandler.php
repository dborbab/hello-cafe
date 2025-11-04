<?php

namespace Source\Support;

use Exception;

class GenericImageHandler
{
    public static function saveImageToEntity(
        array $files,
        string $fieldName,
        string $modelClass,
        int $entityId,
        string $dbColumn = "photo",
        int $maxSize = 5 * 1024 * 1024, // 5MB
        array $allowedTypes = ["image/jpeg", "image/jpg", "image/png"]
    ): array {
        try {
            if (empty($files) || empty($files[$fieldName]["name"])) {
                return [
                    "type" => "error",
                    "message" => "Nenhum arquivo foi enviado"
                ];
            }

            $file = $files[$fieldName];

            // Validar erro no upload
            if ($file['error'] !== UPLOAD_ERR_OK) {
                return [
                    "type" => "error",
                    "message" => "Erro no upload do arquivo"
                ];
            }

            // Verificar se existe tmp
            if (!file_exists($file['tmp_name'])) {
                return [
                    "type" => "error",
                    "message" => "Arquivo temporário não encontrado"
                ];
            }

            // Verificar MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mimeType, $allowedTypes)) {
                return [
                    "type" => "error",
                    "message" => "Formato inválido. Use JPG ou PNG"
                ];
            }

            // Verificar tamanho
            if ($file['size'] > $maxSize) {
                return [
                    "type" => "error",
                    "message" => "Arquivo muito grande. Máximo permitido: " . ($maxSize / 1024 / 1024) . "MB"
                ];
            }

            // Fazer upload usando ImageUploader
            $uploader = new \Source\Support\ImageUploader();
            $upload = $uploader->upload($file);

            if (!$upload) {
                return [
                    "type" => "error",
                    "message" => "Erro ao salvar imagem"
                ];
            }

            // Atualizar no banco
            $entity = new $modelClass();
            $entity->id = $entityId;
            $entity->$dbColumn = $upload;

            $method = "update" . ucfirst($dbColumn); // Ex: updatePhoto, updateImage
            if (!method_exists($entity, $method)) {
                return [
                    "type" => "error",
                    "message" => "Método $method não existe no model"
                ];
            }

            if (!$entity->$method()) {
                // Se falhar, apaga o arquivo
                $fullPath = dirname(__DIR__, 2) . $upload;
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }

                return [
                    "type" => "error",
                    "message" => $entity->getMessage()
                ];
            }

            return [
                "type" => "success",
                "message" => "Imagem atualizada com sucesso",
                "data" => [
                    "id" => $entityId,
                    $dbColumn => $upload
                ]
            ];

        } catch (Exception $e) {
            return [
                "type" => "error",
                "message" => "Erro interno: " . $e->getMessage()
            ];
        }
    }
}