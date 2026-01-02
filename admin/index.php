<?php
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Universo Vedações</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-header { 
            background-color: #333; 
            color: white; 
            padding: 15px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }

        .admin-menu a { 
            color: white; 
            margin-left: 15px; 
            text-decoration: none; 
        }

        .admin-menu a:hover { 
            text-decoration: underline; 
            color: #ffc107; 
        }

        .dashboard-cards { 
            display: flex; 
            gap: 20px; 
            margin-top: 30px; 
        }

        .card { 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
            flex: 1; 
            text-align: center; 
        }

        .btn-acao { 
            display: inline-block;
            padding: 10px 20px; 
            background: #003366; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            margin-top: 10px; 
        }
        
    </style>
</head>
<body>

    <div class="admin-header">
        <h3>Painel Administrativo</h3>
        <div class="admin-menu">
            <a href="../index.php" target="_blank">Ver Site</a>
            <a href="logout.php" style="color: #ff6b6b;">Sair</a>
        </div>
    </div>

    <div class="container" style="padding-top: 40px;">
        <h2>Bem-vindo, Administrador</h2>
        <p>O que você deseja fazer hoje?</p>

        <div class="dashboard-cards">
            <div class="card">
                <h3>Novo Produto</h3>
                <p>Cadastre um novo item no catálogo.</p>
                <a href="adicionar_produto.php" class="btn-acao">Cadastrar +</a>
            </div>

            <div class="card">
                <h3>Gerenciar Produtos</h3>
                <p>Veja, edite ou exclua produtos existentes.</p>
                <a href="listar_produtos.php" class="btn-acao" style="background-color: #555;">Ver Lista</a>
            </div>
            <div class="card">
    <h3>Catálogos PDF</h3>
    <p>Adicione arquivos PDF para download.</p>
    <a href="gerenciar_catalogos.php" class="btn-acao" style="background-color: #d9534f;">Gerenciar</a>
</div>
        </div>
    </div>

</body>
</html>