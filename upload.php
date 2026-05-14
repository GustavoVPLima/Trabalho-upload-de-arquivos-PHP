<?php
// upload.php - Processador de Upload com Validações
session_start();

// Configurações
$uploadDir = 'uploads/';
$maxSize = 5 * 1024 * 1024; // 5MB
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
$maxFiles = 3;

// Criar pasta uploads se não existir
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Inicializar variáveis
$successMsg = '';
$errorMsg = '';
$uploadedFiles = [];

// Verificar se houve upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['arquivos'])) {
    
    $nomeArquivo = isset($_POST['nome_arquivo']) ? trim($_POST['nome_arquivo']) : '';
    $files = $_FILES['arquivos'];
    
    // 🔍 VALIDAÇÃO 1: Quantidade máxima de arquivos
    if (count($files['name']) > $maxFiles) {
        header("Location: index.php?error=" . urlencode("Máximo de $maxFiles arquivos permitidos!"));
        exit;
    }
    
    // 🔍 VALIDAÇÃO 2: Processar cada arquivo
    for ($i = 0; $i < count($files['name']); $i++) {
        
        $fileName = $files['name'][$i];
        $fileTmpName = $files['tmp_name'][$i];
        $fileSize = $files['size'][$i];
        $fileType = $files['type'][$i];
        $fileError = $files['error'][$i];
        
        // 🔍 VALIDAÇÃO 3: Erro de upload
        if ($fileError === UPLOAD_ERR_NO_FILE) continue;
        if ($fileError !== UPLOAD_ERR_OK) {
            $errorMsg .= "Erro no arquivo $fileName: " . $fileError . "<br>";
            continue;
        }
        
        // 🔍 VALIDAÇÃO 4: Tamanho máximo
        if ($fileSize > $maxSize) {
            $errorMsg .= "Arquivo $fileName muito grande (" . round($fileSize/1024/1024, 1) . "MB). Máximo: " . ($maxSize/1024/1024) . "MB<br>";
            continue;
        }
        
        // 🔍 VALIDAÇÃO 5: Tipo de arquivo
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        if (!in_array($fileExt, $allowedExts) || !in_array($fileType, $allowedTypes)) {
            $errorMsg .= "Tipo de arquivo $fileName não permitido. Use: JPG, PNG, GIF, PDF<br>";
            continue;
        }
        
        // 🔍 VALIDAÇÃO 6: Arquivo vazio
        if ($fileSize === 0) {
            $errorMsg .= "Arquivo $fileName está vazio<br>";
            continue;
        }
        
        // 📝 Gerar nome único
        $newFileName = ($nomeArquivo ? $nomeArquivo . '_' : '') . time() . '_' . $i . '.' . $fileExt;
        $filePath = $uploadDir . $newFileName;
        
        // 💾 MOVER ARQUIVO COM move_uploaded_file()
        if (move_uploaded_file($fileTmpName, $filePath)) {
            $uploadedFiles[] = [
                'nome_original' => $fileName,
                'nome_novo' => $newFileName,
                'tamanho' => round($fileSize / 1024, 1) . ' KB',
                'tipo' => $fileType,
                'caminho' => $filePath
            ];
        } else {
            $errorMsg .= "Erro ao mover arquivo $fileName<br>";
        }
    }
    
    // 📊 Resultados
    if (!empty($uploadedFiles)) {
        $_SESSION['uploaded_files'] = $uploadedFiles;
        $successMsg = count($uploadedFiles) . " arquivo(s) enviado(s) com sucesso!";
        header("Location: lista.php?success=" . urlencode($successMsg));
    } elseif (empty($errorMsg)) {
        header("Location: index.php?error=Nenhum arquivo válido foi enviado");
    } else {
        header("Location: index.php?error=" . urlencode($errorMsg));
    }
} else {
    header("Location: index.php?error=Método inválido");
}
exit;
?>