<?php

namespace Source\Support;

class MyImageUploader
{
    private const UPLOAD_DIR = "images/";
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png'];
    private const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5MB

    /**
     * Faz upload de imagem e retorna o caminho relativo
     * 
     * @param array $file $_FILES['photo']
     * @return string|null Caminho relativo como: upload/images/hash.jpg
     */
    public static function upload(array $file): ?string
    {
        try {
            // Validar se o arquivo foi enviado
            if (empty($file["name"]) || $file["error"] !== UPLOAD_ERR_OK) {
                error_log("[MyImageUploader] Arquivo não enviado ou erro: " . ($file["error"] ?? "desconhecido"));
                return null;
            }

            // Extrair extensão do arquivo original
            $extensao = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
            error_log("[MyImageUploader] Extensão extraída: " . $extensao);

            // Validar extensão
            if (!in_array($extensao, self::ALLOWED_EXTENSIONS)) {
                error_log("[MyImageUploader] Extensão não permitida: " . $extensao);
                return null;
            }

            // Validar tamanho
            if ($file["size"] > self::MAX_FILE_SIZE) {
                error_log("[MyImageUploader] Arquivo muito grande: " . $file["size"] . " bytes");
                return null;
            }

            // Criar diretório se não existir
            $diretorio = __DIR__ . "/../../" . self::UPLOAD_DIR;
            if (!is_dir($diretorio)) {
                if (!mkdir($diretorio, 0755, true)) {
                    error_log("[MyImageUploader] Falha ao criar diretório: " . $diretorio);
                    return null;
                }
                error_log("[MyImageUploader] Diretório criado: " . $diretorio);
            }

            // Gerar nome único preservando extensão
            $novoNome = md5(uniqid(rand(), true)) . "." . $extensao;
            error_log("[MyImageUploader] Nome único gerado: " . $novoNome);

            // Construir caminho completo
            $caminhoCompleto = $diretorio . $novoNome;
            error_log("[MyImageUploader] Caminho completo: " . $caminhoCompleto);

            // Mover arquivo
            if (!move_uploaded_file($file["tmp_name"], $caminhoCompleto)) {
                error_log("[MyImageUploader] Falha ao mover arquivo para: " . $caminhoCompleto);
                return null;
            }

            // Verificar se arquivo foi criado
            if (!file_exists($caminhoCompleto)) {
                error_log("[MyImageUploader] Arquivo não foi criado: " . $caminhoCompleto);
                return null;
            }

            error_log("[MyImageUploader] Arquivo salvo com sucesso: " . $caminhoCompleto);

            // Retornar caminho relativo para salvar no banco
            $caminhoRelativo = self::UPLOAD_DIR . $novoNome;
            error_log("[MyImageUploader] Retornando caminho relativo: " . $caminhoRelativo);
            
            return $caminhoRelativo;

        } catch (\Exception $e) {
            error_log("[MyImageUploader] Exception: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Deleta uma imagem
     * 
     * @param string $caminhoRelativo Caminho relativo: upload/images/hash.jpg
     * @return bool
     */
    public static function delete(string $caminhoRelativo): bool
    {
        if (empty($caminhoRelativo)) {
            return false;
        }

        try {
            $caminhoCompleto = __DIR__ . "/../../" . $caminhoRelativo;
            
            if (file_exists($caminhoCompleto)) {
                if (unlink($caminhoCompleto)) {
                    error_log("[MyImageUploader] Arquivo deletado: " . $caminhoCompleto);
                    return true;
                }
                error_log("[MyImageUploader] Falha ao deletar: " . $caminhoCompleto);
                return false;
            }

            error_log("[MyImageUploader] Arquivo não existe: " . $caminhoCompleto);
            return false;
        } catch (\Exception $e) {
            error_log("[MyImageUploader] Exception ao deletar: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Valida se o arquivo é uma imagem válida
     * 
     * @param array $file $_FILES['photo']
     * @return array ['valid' => bool, 'message' => string]
     */
    public static function validate(array $file): array
    {
        if (empty($file["name"])) {
            return [
                "valid" => false,
                "message" => "Nenhuma imagem foi enviada"
            ];
        }

        if ($file["error"] !== UPLOAD_ERR_OK) {
            return [
                "valid" => false,
                "message" => "Erro ao fazer upload: " . self::getUploadError($file["error"])
            ];
        }

        $extensao = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($extensao, self::ALLOWED_EXTENSIONS)) {
            return [
                "valid" => false,
                "message" => "Por favor, envie uma imagem do tipo jpg, jpeg ou png"
            ];
        }

        if ($file["size"] > self::MAX_FILE_SIZE) {
            return [
                "valid" => false,
                "message" => "Imagem muito grande. Máximo de 5MB"
            ];
        }

        return ["valid" => true, "message" => "Imagem válida"];
    }

    private static function getUploadError(int $code): string
    {
        $erros = [
            UPLOAD_ERR_INI_SIZE => 'Arquivo excede upload_max_filesize',
            UPLOAD_ERR_FORM_SIZE => 'Arquivo excede MAX_FILE_SIZE',
            UPLOAD_ERR_PARTIAL => 'Upload parcial',
            UPLOAD_ERR_NO_FILE => 'Nenhum arquivo enviado',
            UPLOAD_ERR_NO_TMP_DIR => 'Diretório temporário ausente',
            UPLOAD_ERR_CANT_WRITE => 'Falha ao escrever arquivo',
            UPLOAD_ERR_EXTENSION => 'Upload bloqueado pela extensão',
        ];
        return $erros[$code] ?? 'Erro desconhecido';
    }
}