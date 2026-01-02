<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Universo Vedações | Retentores, O-rings e Reparos Hidráulicos</title>
    <meta name="description" content="Especialistas em vedações industriais: Retentores, Gaxetas, O-rings e Kits de Reparo. Mais de 30.000 itens em estoque em Belo Horizonte.">
    <link rel="icon" href="assets/img/logo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
    <div class="container navbar">
        <div class="logo">
            <a href="index.php">
                <img src="assets/img/logo.png" alt="Universo Vedações">
            </a>
        </div>
        
        <div class="menu-icon" onclick="toggleMenu()">
            <i class="fas fa-bars"></i>
        </div>
        
        <nav class="nav-links" id="menuPrincipal">
            <a href="index.php">Home</a>
            <a href="produtos.php">Produtos</a>
            <a href="catalogo.php">Catálogo</a>
            <a href="contato.php">Contato</a>
        </nav>
    </div>
</header>

<script>
    function toggleMenu() {
        var menu = document.getElementById("menuPrincipal");
        menu.classList.toggle("active");
    }
</script>

<main>
    <?php if(basename($_SERVER['PHP_SELF']) != 'index.php'): ?>
        <div class="container">
    <?php endif; ?>