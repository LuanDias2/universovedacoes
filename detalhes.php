<?php 
require_once 'includes/conexao.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute([':id' => $id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    header("Location: index.php");
    exit;
}

$stmt_midias = $pdo->prepare("SELECT * FROM midias WHERE produto_id = :id");
$stmt_midias->execute([':id' => $id]);
$midias = $stmt_midias->fetchAll(PDO::FETCH_ASSOC);

$capa = (count($midias) > 0) ? $midias[0] : null;

$telefone_zap = "559999999999"; 
$nome_produto = urlencode($produto['nome']); 
$link_zap = "https://api.whatsapp.com/send?l=pt&phone=$telefone_zap&text=Olá, vi o produto *$nome_produto* no site e gostaria de um orçamento.";

include 'includes/header.php'; 
?>

<div class="container">
    
    <a href="index.php" style="display:inline-block; margin-top:20px; color:#666; text-decoration:none;">
        <i class="fas fa-arrow-left"></i> Voltar ao Catálogo
    </a>

    <div class="detalhes-container">
        
        <div class="galeria-produto">
            
            <div class="imagem-destaque" id="box-destaque">
                <?php if($capa): ?>
                    <?php if($capa['tipo'] == 'video'): ?>
                        <video src="uploads/<?php echo $capa['caminho_arquivo']; ?>" controls autoplay muted></video>
                    <?php else: ?>
                        <img src="uploads/<?php echo $capa['caminho_arquivo']; ?>" alt="<?php echo $produto['nome']; ?>">
                    <?php endif; ?>
                <?php else: ?>
                    <p style="color:#ccc;">Sem imagem</p>
                <?php endif; ?>
            </div>

            <div class="miniaturas">
                <?php foreach($midias as $m): ?>
                    <div onclick="trocarMidia('uploads/<?php echo $m['caminho_arquivo']; ?>', '<?php echo $m['tipo']; ?>')">
                        <?php if($m['tipo'] == 'video'): ?>
                            <video src="uploads/<?php echo $m['caminho_arquivo']; ?>"></video>
                        <?php else: ?>
                            <img src="uploads/<?php echo $m['caminho_arquivo']; ?>">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="info-produto">
            <span class="categoria-tag"><?php echo $produto['categoria']; ?></span>
            
            <h2><?php echo $produto['nome']; ?></h2>
            
            <div class="descricao-produto">
                <?php echo nl2br($produto['descricao']); ?>
            </div>

            <a href="<?php echo $link_zap; ?>" target="_blank" class="btn-compra-zap">
                <i class="fab fa-whatsapp"></i> Solicitar Orçamento
            </a>
            
            <p style="margin-top: 15px; font-size: 0.9em; color: #666; text-align: center;">
                <i class="fas fa-lock"></i> Compra segura direto com o vendedor.
            </p>
        </div>

    </div>
</div>

<script>
    function trocarMidia(caminho, tipo) {
        var box = document.getElementById('box-destaque');
        
        if(tipo === 'video') {
            box.innerHTML = '<video src="' + caminho + '" controls autoplay></video>';
        } else {
            box.innerHTML = '<img src="' + caminho + '">';
        }
    }
</script>

<?php include 'includes/footer.php'; ?>