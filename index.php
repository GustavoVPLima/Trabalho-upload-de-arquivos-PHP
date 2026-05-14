<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload de Arquivos - PHP</title>

    <style>
        * { font-family: Arial, sans-serif; 
            margin: 0; padding: 0; 
            box-sizing: border-box; 
        }
        body{ 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            padding: 20px; 
        }
        .container {
            max-width: 600px;
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 15px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
        }
        h1 { 
            text-align: center; 
            color: #333; 
            margin-bottom: 30px; 
        }
        .form-group { 
            margin-bottom: 20px; 
        }
        label { display: block; 
            margin-bottom: 8px; 
            font-weight: bold; 
            color: #555; 
        }
        input[type="file"] {
            width: 100%; 
            padding: 12px; 
            border: 2px dashed #667eea; 
            border-radius: 10px; 
            background: #f8f9ff; 
            transition: all 0.3s; 
        }
        input[type="file"]:hover { 
            border-color: #764ba2; 
            background: #f0f2ff; 
        }
        input[type="text"], input[type="number"] { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
            font-size: 16px; 
        }
        input[type="text"]:focus, input[type="number"]:focus { 
            outline: none; 
            border-color: #667eea; 
            box-shadow: 0 0 10px rgba(102,126,234,0.3); 
        }
        button { 
            background: linear-gradient(45deg, #667eea, #764ba2); 
            color: white; padding: 15px 30px; 
            border: none; 
            border-radius: 10px; 
            font-size: 16px; 
            font-weight: bold; 
            cursor: pointer; 
            width: 100%; 
            transition: transform 0.3s; 
        }
        button:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 10px 25px rgba(102,126,234,0.4); 
        }
        .info { 
            background: #e8f4f8; 
            padding: 15px; 
            border-radius: 10px; 
            margin-bottom: 20px; 
            border-left: 5px solid #667eea; 
        }
        .error { 
            background: #fee; 
            color: #c33; 
            padding: 15px; 
            border-radius: 10px; 
            margin-bottom: 20px; 
            border-left: 5px solid #c33; 
        }
        .success { 
            background: #efe; color: #393; 
            padding: 15px; 
            border-radius: 10px; 
            margin-bottom: 20px; 
            border-left: 5px solid #393; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📁 Upload de Arquivos PHP</h1>
        
        <div class="info">
            <strong>✅ Limites permitidos:</strong><br>
            - Máximo 5MB por arquivo<br>
            - Tipos: JPG, PNG, GIF, PDF (máx 3 arquivos)
        </div>

        <?php
        // Mostrar mensagens de sucesso/erro
        if (isset($_GET['success'])) echo '<div class="success">✅ ' . htmlspecialchars($_GET['success']) . '</div>';
        if (isset($_GET['error'])) echo '<div class="error">❌ ' . htmlspecialchars($_GET['error']) . '</div>';
        ?>

        <div style="text-align:center; margin-bottom: 20px;">
            <a href="lista.php" style="display:inline-block; background:#28a745; color:white; padding:10px 16px; text-decoration:none; border-radius:8px; font-weight:bold;">📋 Ver arquivos enviados</a>
        </div>
        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>📝 Nome do Arquivo (opcional):</label>
                <input type="text" name="nome_arquivo" placeholder="Ex: Relatorio_Vendas_2024">
            </div>
            
            <div class="form-group">
                <label>📁 Selecione os arquivos:</label>
                <input type="file" name="arquivos[]" multiple accept="image/*,.pdf" required>
            </div>
            
            <div class="form-group">
                <label>📏 Tamanho máximo por arquivo:</label>
                <input type="number" name="tamanho_max" value="5" min="1" max="10" readonly>
                <small>MB (configurado no servidor)</small>
            </div>
            
            <button type="submit">🚀 Enviar Arquivos</button>
        </form>
    </div>
</body>
</html>
