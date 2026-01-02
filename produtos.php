<?php 
require_once 'includes/conexao.php';
include 'includes/header.php'; 

$busca = "";
if (isset($_GET['busca'])) {
    $busca = $_GET['busca'];
    $sql = "SELECT p.*, (SELECT caminho_arquivo FROM midias WHERE produto_id = p.id LIMIT 1) as foto_capa 
            FROM produtos p 
            WHERE p.nome LIKE :busca OR p.categoria LIKE :busca 
            ORDER BY p.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':busca' => "%$busca%"]);
} else {
    $sql = "SELECT p.*, (SELECT caminho_arquivo FROM midias WHERE produto_id = p.id LIMIT 1) as foto_capa 
            FROM produtos p 
            ORDER BY p.id DESC";
    $stmt = $pdo->query($sql);
}

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    
    <h2 class="section-title">
        <?php echo ($busca) ? "Resultado da busca por: " . htmlspecialchars($busca) : "Todos os Produtos"; ?>
    </h2>

    <div class="grade-completa">
        <?php if(count($produtos) > 0): ?>
            <?php foreach($produtos as $prod): ?>
                
                <a href="detalhes.php?id=<?php echo $prod['id']; ?>" class="card-produto">
                    <div class="card-img-wrapper">
                        <?php if($prod['foto_capa']): ?>
                            <img src="uploads/<?php echo $prod['foto_capa']; ?>" alt="<?php echo $prod['nome']; ?>">
                        <?php else: ?>
                            <div style="color: #ccc; text-align: center;">
                                <i class="fas fa-image fa-2x"></i><br>Sem foto
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-info">
                        <h3><?php echo $prod['nome']; ?></h3>
                    </div>
                    <div class="btn-ver">VER DETALHES</div>
                </a>

            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                <h3>Nenhum produto encontrado.</h3>
                <p>Tente buscar por outro nome ou navegue pelo catálogo.</p>
                <a href="produtos.php" style="color: #003366; font-weight: bold;">Ver tudo</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="cta-box">
        <h3>Não encontrou o que procurava?</h3>
        <p>Para mais informações, especificações técnicas detalhadas ou encomendas, veja nosso catálogo completo ou fale diretamente conosco.</p>
        
        <div class="botoes-cta">
            <a href="https://api.whatsapp.com/send?l=pt&phone=559999999999&text=Ol%C3%A1%2C%20estou%20na%20p%C3%A1gina%20de%20produtos%20e%20tenho%20uma%20d%C3%BAvida." 
               target="_blank" class="btn-cta btn-whats">
                <i class="fab fa-whatsapp"></i> Entrar em Contato
            </a>

            <a href="catalogo.php" class="btn-cta btn-catalogo">
                <i class="fas fa-book-open"></i> Ver Catálogo PDF
            </a>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>