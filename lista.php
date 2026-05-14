<?php
session_start();
$uploadedFiles = $_SESSION['uploaded_files'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arquivos Enviados</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f5f5f5; 
            padding: 20px; 
        }
        .container { 
            max-width: 800px; 
            margin: 0 auto; background: white; 
            padding: 30px; border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            padding: 15px; 
            text-align: left; 
            border-bottom: 1px solid #eee; 
        }
        th { 
            background: #667eea; 
            color: white; 
            font-weight: bold; 
        }
        tr:hover { 
            background: #f8f9ff;
        }
        .file-icon { 
            font-size: 24px; 
            margin-right: 10px; 
        }
        .size { 
            color: #666; 
            font-size: 14px;
        }
        .btn {
            background: #28a745; 
            color: white; 
            padding: 8px 15px; 
            text-decoration: none; 
            border-radius: 5px; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Arquivos Enviados</h1>
        <?php if (empty($uploadedFiles)): ?>
            <p style="text-align: center; color: #666; font-size: 18px;">Nenhum arquivo enviado ainda</p>
            <a href="index.php" class="btn" style="display: block; text-align: center; margin-top: 20px;">← Voltar ao Upload</a>
        <?php else: ?>
            <table>
                <tr>
                    <th>📄 Arquivo</th>
                    <th>📏 Tamanho</th>
                    <th>📂 Tipo</th>
                    <th>🔗 Download</th>
                </tr>
                <?php foreach ($uploadedFiles as $file): ?>
                    <tr>
                        <td>
                            <span class="file-icon">
                                <?= pathinfo($file['nome_original'], PATHINFO_EXTENSION) === 'pdf' ? '📕' : '🖼️' ?>
                            </span>
                            <?= htmlspecialchars($file['nome_original']) ?> 
                            <br><small style="color: #999;">→ <?= htmlspecialchars($file['nome_novo']) ?></small>
                        </td>
                        <td><span class="size"><?= $file['tamanho'] ?></span></td>
                        <td><?= htmlspecialchars($file['tipo']) ?></td>
                        <td>
                            <a href="<?= $file['caminho'] ?>" class="btn" download>⬇️ Download</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <a href="index.php" class="btn" style="margin-top: 20px; display: inline-block;">➕ Enviar Mais</a>
        <?php endif; ?>
    </div>
</body>
</html>