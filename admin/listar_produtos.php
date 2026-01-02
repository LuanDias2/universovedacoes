<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/conexao.php';

$sql = "SELECT p.*, 
        (SELECT caminho_arquivo FROM midias WHERE produto_id = p.id LIMIT 1) as foto_capa 
        FROM produtos p 
        ORDER BY p.id DESC"; 

$stmt = $pdo->query($sql);
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Produtos - Universo Vedações</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .tabela-produtos { 
            width: 100%; 
            border-collapse: collapse; 
            background: white; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
        }

        .tabela-produtos th, .tabela-produtos td { 
            padding: 15px; 
            text-align: left; 
            border-bottom: 1px solid #ddd; 
        }

        .tabela-produtos th { 
            background-color: #003366; 
            color: white; 
        }

        .tabela-produtos tr:hover { 
            background-color: #f1f1f1; 
        }
        
        .miniatura { 
            width: 60px; 
            height: 60px; 
            object-fit: cover; 
            border-radius: 4px; 
            border: 1px solid #ccc; 
        }

        .sem-foto { 
            width: 60px; 
            height: 60px; 
            background: #eee; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 10px; 
            color: #999; 
            border-radius: 4px; 
        }
    
        .acoes a { 
            margin-right: 10px; 
            text-decoration: none; 
            padding: 5px 10px; 
            border-radius: 4px; 
            font-size: 14px; 
        }

        .btn-editar { 
            background-color: #ffc107; 
            color: #333; 
        }

        .btn-excluir { 
            background-color: #dc3545; 
            color: white; 
        }
        
        .top-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
        }

        .btn-novo { 
            background-color: #28a745; 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
        }
    </style>
</head>
<body>

    <div class="container" style="padding: 40px 0;">
        <div class="top-bar">
            <h2><a href="index.php" style="color: #333; text-decoration:none;"><i class="fas fa-arrow-left"></i></a> Lista de Produtos</h2>
            <a href="adicionar_produto.php" class="btn-novo"><i class="fas fa-plus"></i> Novo Produto</a>
        </div>

        <table class="tabela-produtos">
            <thead>
                <tr>
                    <th width="80">Foto</th>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th width="150">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($produtos) > 0): ?>
                    <?php foreach($produtos as $prod): ?>
                    <tr>
                        <td>
                            <?php if($prod['foto_capa']): ?>
                                <img src="../uploads/<?php echo $prod['foto_capa']; ?>" class="miniatura">
                            <?php else: ?>
                                <div class="sem-foto">Sem Foto</div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo $prod['nome']; ?></strong></td>
                        <td><?php echo $prod['categoria']; ?></td>
                        <td class="acoes">
                            <a href="editar_produto.php?id=<?php echo $prod['id']; ?>" class="btn-editar"><i class="fas fa-edit"></i></a>
                            
                            <a href="excluir_produto.php?id=<?php echo $prod['id']; ?>" 
                               class="btn-excluir" 
                               onclick="return confirm('Tem certeza que deseja excluir este produto?');">
                               <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding: 30px;">Nenhum produto cadastrado ainda.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>