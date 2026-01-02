<?php
session_start();

if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/conexao.php';

if (!isset($_GET['id'])) {
    header("Location: listar_produtos.php");
    exit;
}

$id_produto = $_GET['id'];
$mensagem = "";

if (isset($_GET['deletar_imagem'])) {
    $id_midia = $_GET['deletar_imagem'];
    
    $stmt = $pdo->prepare("SELECT caminho_arquivo FROM midias WHERE id = :id AND produto_id = :pid");
    $stmt->execute([':id' => $id_midia, ':pid' => $id_produto]);
    $arquivo = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($arquivo) {
        $caminho = "../uploads/" . $arquivo['caminho_arquivo'];
        if (file_exists($caminho)) {
            unlink($caminho); 
        }

        $pdo->prepare("DELETE FROM midias WHERE id = :id")->execute([':id' => $id_midia]);
    }

    header("Location: editar_produto.php?id=$id_produto");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $descricao = $_POST['descricao'];

    try {
        $sql = "UPDATE produtos SET nome = :nome, categoria = :categoria, descricao = :descricao WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':nome' => $nome, ':categoria' => $categoria, ':descricao' => $descricao, ':id' => $id_produto]);

        if (isset($_FILES['arquivos']) && count($_FILES['arquivos']['name']) > 0) {
            $total = count($_FILES['arquivos']['name']);
            for ($i = 0; $i < $total; $i++) {
                $nome_arquivo = $_FILES['arquivos']['name'][$i];
                if(!empty($nome_arquivo)){
                    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);
                    $novo_nome = uniqid() . "." . $extensao;
                    $destino = "../uploads/" . $novo_nome;

                    if (move_uploaded_file($_FILES['arquivos']['tmp_name'][$i], $destino)) {
                        $tipo = in_array(strtolower($extensao), ['mp4', 'mov', 'avi']) ? 'video' : 'imagem';
                        $pdo->prepare("INSERT INTO midias (produto_id, caminho_arquivo, tipo) VALUES (?, ?, ?)")
                            ->execute([$id_produto, $novo_nome, $tipo]);
                    }
                }
            }
        }
        $mensagem = "<div style='color: green; margin-bottom: 15px;'>Alterações salvas com sucesso!</div>";

    } catch (PDOException $e) {
        $mensagem = "<div style='color: red;'>Erro: " . $e->getMessage() . "</div>";
    }
}

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute([':id' => $id_produto]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) { header("Location: listar_produtos.php"); exit; }

$stmt_midias = $pdo->prepare("SELECT * FROM midias WHERE produto_id = :id");
$stmt_midias->execute([':id' => $id_produto]);
$midias = $stmt_midias->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .form-container { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            max-width: 800px; 
            margin: 0 auto; 
        }

        label { 
            display: block; 
            margin-top: 15px; 
            font-weight: bold; 
        }

        input[type="text"], textarea { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
        }

        .galeria-admin { 
            display: flex; 
            gap: 10px; 
            flex-wrap: wrap; 
            margin-top: 10px; 
        }

        .item-galeria { 
            position: relative; 
            width: 100px; 
            height: 100px; 
            border: 1px solid #ddd; 
        }

        .item-galeria img, .item-galeria video { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        }

        .btn-apagar-img { 
            position: absolute; 
            top: -5px; 
            right: -5px; 
            background: red; 
            color: white; 
            width: 20px; 
            height: 20px; 
            text-align: center; 
            line-height: 20px; 
            border-radius: 50%; 
            text-decoration: none; 
            font-size: 12px; 
        }

        .btn-salvar { 
            background-color: #ffc107; 
            color: #333; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 16px; 
            margin-top: 20px; 
            width: 100%; 
            font-weight: bold;
        }
        
    </style>
</head>
<body>

    <div class="container" style="padding: 40px 0;">
        <a href="listar_produtos.php" style="text-decoration:none; color:#666;">&larr; Voltar para a lista</a>
        
        <div class="form-container">
            <h2>Editar Produto</h2>
            <?php echo $mensagem; ?>

            <form method="POST" enctype="multipart/form-data">
                
                <label>Nome:</label>
                <input type="text" name="nome" value="<?php echo $produto['nome']; ?>" required>

                <label>Categoria:</label>
                <input type="text" name="categoria" list="categorias" value="<?php echo $produto['categoria']; ?>">
                <datalist id="categorias">
                    <option value="Retentores">
                    <option value="Anéis O-rings">
                    <option value="Gaxetas">
                    <option value="Reparos Hidráulicos">
                </datalist>

                <label>Descrição:</label>
                <textarea name="descricao" rows="5"><?php echo $produto['descricao']; ?></textarea>

                <label>Imagens Atuais:</label>
                <div class="galeria-admin">
                    <?php foreach($midias as $m): ?>
                        <div class="item-galeria">
                            <?php if($m['tipo'] == 'imagem'): ?>
                                <img src="../uploads/<?php echo $m['caminho_arquivo']; ?>">
                            <?php else: ?>
                                <video src="../uploads/<?php echo $m['caminho_arquivo']; ?>"></video>
                            <?php endif; ?>
                            
                            <a href="editar_produto.php?id=<?php echo $id_produto; ?>&deletar_imagem=<?php echo $m['id']; ?>" 
                               class="btn-apagar-img" 
                               onclick="return confirm('Apagar esta imagem?');">X</a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <label style="margin-top: 20px;">Adicionar Mais Fotos/Vídeos:</label>
                <input type="file" name="arquivos[]" multiple accept="image/*,video/*">

                <button type="submit" class="btn-salvar">Salvar Alterações</button>
            </form>
        </div>
    </div>

</body>
</html>