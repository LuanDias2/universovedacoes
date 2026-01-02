<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/conexao.php';

$mensagem = "";

if (isset($_GET['deletar'])) {
    $id = $_GET['deletar'];
    $stmt = $pdo->prepare("SELECT arquivo_pdf FROM catalogos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $cat = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($cat) {
        $caminho = "../uploads/" . $cat['arquivo_pdf'];
        if (file_exists($caminho)) unlink($caminho); 
        
        $pdo->prepare("DELETE FROM catalogos WHERE id = :id")->execute([':id' => $id]);
    }
    header("Location: gerenciar_catalogos.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    
    if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] == 0) {
        $extensao = pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION);
        
        if (strtolower($extensao) == 'pdf') {
            $novo_nome = "catalogo_" . uniqid() . ".pdf";
            $destino = "../uploads/" . $novo_nome;
            
            if (move_uploaded_file($_FILES['pdf']['tmp_name'], $destino)) {
                $sql = "INSERT INTO catalogos (titulo, arquivo_pdf) VALUES (:titulo, :arquivo)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':titulo' => $titulo, ':arquivo' => $novo_nome]);
                
                $mensagem = "<div style='color:green; margin-bottom:15px;'>Catálogo adicionado com sucesso!</div>";
            } else {
                $mensagem = "<div style='color:red;'>Erro ao salvar arquivo na pasta uploads. Verifique permissões.</div>";
            }
        } else {
            $mensagem = "<div style='color:red;'>Por favor, envie apenas arquivos .PDF</div>";
        }
    }
}

$lista = $pdo->query("SELECT * FROM catalogos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Catálogos</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .painel-box { 
            background: white; 
            padding: 25px; 
            border-radius: 8px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
            margin-bottom: 30px; 
        }

        input[type="text"], input[type="file"] {
            width: 100%; 
            padding: 10px; 
            margin: 10px 0; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
        }

        .btn-salvar {
            background: #28a745; 
            color: white; 
            border: none; 
            padding: 10px 20px; 
            cursor: pointer; 
            border-radius: 4px; 
        }

        .tabela-cat { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }

        .tabela-cat th, .tabela-cat td { 
            padding: 12px; 
            border-bottom: 1px solid #eee; 
            text-align: left; 
        }

        .btn-del { 
            color: red; 
            text-decoration: none; 
        }
        
    </style>
</head>
<body>
    <div class="container" style="padding: 40px 0;">
        <a href="index.php" style="text-decoration:none; color:#666;">&larr; Voltar ao Painel</a>
        <h2>Gerenciar Catálogos PDF</h2>
        <?php echo $mensagem; ?>

        <div class="painel-box">
            <h3>Adicionar Novo</h3>
            <form method="POST" enctype="multipart/form-data">
                <label>Título do Catálogo:</label>
                <input type="text" name="titulo" required placeholder="Ex: Catálogo de Retentores 2024">
                
                <label>Arquivo PDF:</label>
                <input type="file" name="pdf" accept="application/pdf" required>
                
                <button type="submit" class="btn-salvar">Enviar Catálogo</button>
            </form>
        </div>

        <div class="painel-box">
            <h3>Catálogos Existentes</h3>
            <table class="tabela-cat">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Arquivo</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($lista as $item): ?>
                    <tr>
                        <td><i class="fas fa-file-pdf" style="color:red; margin-right:5px;"></i> <?php echo $item['titulo']; ?></td>
                        <td><a href="../uploads/<?php echo $item['arquivo_pdf']; ?>" target="_blank">Abrir PDF</a></td>
                        <td>
                            <a href="gerenciar_catalogos.php?deletar=<?php echo $item['id']; ?>" 
                               class="btn-del" onclick="return confirm('Apagar este catálogo?');">
                                <i class="fas fa-trash"></i> Excluir
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>