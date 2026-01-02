<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $descricao = $_POST['descricao'];

    try {
        $sql = "INSERT INTO produtos (nome, categoria, descricao) VALUES (:nome, :categoria, :descricao)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':nome' => $nome, ':categoria' => $categoria, ':descricao' => $descricao]);
        
        $produto_id = $pdo->lastInsertId();

        if (isset($_FILES['arquivos']) && count($_FILES['arquivos']['name']) > 0) {
            
            $total_arquivos = count($_FILES['arquivos']['name']);

            for ($i = 0; $i < $total_arquivos; $i++) {
                $nome_arquivo = $_FILES['arquivos']['name'][$i];
                $tmp_name = $_FILES['arquivos']['tmp_name'][$i];
                
                if(!empty($nome_arquivo)){
                    
                    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);
                    $novo_nome = uniqid() . "." . $extensao;
                    $destino = "../uploads/" . $novo_nome;

                    if (move_uploaded_file($tmp_name, $destino)) {
                        
                        $tipo = in_array(strtolower($extensao), ['mp4', 'mov', 'avi']) ? 'video' : 'imagem';

                        $sql_midia = "INSERT INTO midias (produto_id, caminho_arquivo, tipo) VALUES (:pid, :caminho, :tipo)";
                        $stmt_midia = $pdo->prepare($sql_midia);
                        $stmt_midia->execute([
                            ':pid' => $produto_id,
                            ':caminho' => $novo_nome, 
                            ':tipo' => $tipo
                        ]);
                    }
                }
            }
        }

        $mensagem = "<div style='color: green; margin-bottom: 15px;'>Produto cadastrado com sucesso!</div>";

    } catch (PDOException $e) {
        $mensagem = "<div style='color: red; margin-bottom: 15px;'>Erro ao cadastrar: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Produto - Universo Vedações</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        
        .form-container { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            max-width: 600px; 
            margin: 0 auto; 
        }

        label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: bold; 
            color: #333; 
        }

        input[type="text"], textarea, select { 
            width: 100%; 
            padding: 10px; 
            margin-bottom: 15px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
        }

        textarea { 
            height: 100px; 
            resize: vertical; 
        }

        .btn-salvar { 
            background-color: #28a745; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 16px; 
            width: 100%; 
        }

        .btn-salvar:hover { 
            background-color: #218838; 
        }

        .btn-voltar { 
            display: inline-block; 
            margin-bottom: 15px; 
            text-decoration: none; 
            color: #666; 
        }

    </style>
</head>
<body>

    <div class="container" style="padding: 40px 0;">
        <a href="index.php" class="btn-voltar">&larr; Voltar ao Painel</a>
        
        <div class="form-container">
            <h2 style="margin-bottom: 20px; border-bottom: 2px solid #ffc107; padding-bottom: 10px;">Cadastrar Novo Produto</h2>
            
            <?php echo $mensagem; ?>

            <form method="POST" enctype="multipart/form-data">
                
                <label>Nome do Produto:</label>
                <input type="text" name="nome" required placeholder="Ex: Retentor Arca 50mm">

                <label>Categoria:</label>
                <input type="text" name="categoria" list="categorias" placeholder="Ex: Retentores">
                <datalist id="categorias">
                    <option value="Retentores">
                    <option value="Anéis O-rings">
                    <option value="Gaxetas">
                    <option value="Reparos Hidráulicos">
                </datalist>

                <label>Descrição Técnica:</label>
                <textarea name="descricao" placeholder="Detalhes sobre o material, dimensões, etc..."></textarea>

                <label>Fotos e Vídeos:</label>
                <p style="font-size: 0.8em; color: #666; margin-bottom: 5px;">Segure a tecla CTRL para selecionar vários arquivos.</p>
                <input type="file" name="arquivos[]" multiple accept="image/*,video/*">

                <button type="submit" class="btn-salvar" style="margin-top: 20px;">Salvar Produto</button>
            </form>
        </div>
    </div>

</body>
</html>