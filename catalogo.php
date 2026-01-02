<?php 
require_once 'includes/conexao.php';
include 'includes/header.php'; 

$stmt = $pdo->query("SELECT * FROM catalogos ORDER BY id DESC");
$catalogos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h2 class="section-title">Catálogos Disponíveis</h2>
    <p style="text-align: center; color: #666; margin-bottom: 40px;">Clique abaixo para visualizar ou baixar nossos catálogos em PDF.</p>

    <div class="grade-completa">
        <?php if(count($catalogos) > 0): ?>
            <?php foreach($catalogos as $cat): ?>
                
                <div class="card-produto" style="text-align: center; padding-top: 30px;">
                    <div style="font-size: 80px; color: #d9534f;">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    
                    <div class="card-info">
                        <h3 style="font-size: 1.3em;"><?php echo $cat['titulo']; ?></h3>
                    </div>

                    <a href="uploads/<?php echo $cat['arquivo_pdf']; ?>" target="_blank" class="btn-ver" style="background-color: #d9534f; color: white;">
                        <i class="fas fa-download"></i> ABRIR PDF
                    </a>
                </div>

            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center;">
                <p>Nenhum catálogo disponível no momento.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>