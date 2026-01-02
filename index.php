<?php 
require_once 'includes/conexao.php';
include 'includes/header.php'; 

$sql = "SELECT p.*, 
        (SELECT caminho_arquivo FROM midias WHERE produto_id = p.id LIMIT 1) as foto_capa 
        FROM produtos p 
        ORDER BY p.id DESC 
        LIMIT 8";
$stmt = $pdo->query($sql);
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

</div> 

<section class="hero">
    <div class="hero-content">
        <h2>Encontre a vedação ideal para sua máquina</h2>
        <p style="margin-bottom: 20px; font-size: 1.2em;">Mais de 30.000 itens em estoque</p>
        
        <form action="produtos.php" method="GET" class="search-box">
            <input type="text" name="busca" placeholder="O que você procura? (Ex: Retentor, Gaxeta...)">
            <button type="submit"><i class="fas fa-search"></i> Buscar</button>
        </form>
    </div>
</section>

<div class="container">
<h2 class="section-title">Nossos Produtos em Destaque</h2>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <div class="swiper mySwiper" style="padding: 20px 5px 50px 5px;">
        <div class="swiper-wrapper">
            <?php if(count($produtos) > 0): ?>
                <?php foreach($produtos as $prod): ?>
                    
                    <div class="swiper-slide">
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
                                <h3 style="font-size: 1.4em; margin: 10px 0;"><?php echo $prod['nome']; ?></h3>
                            </div>
                            <div class="btn-ver">VER DETALHES</div>
                        </a>
                    </div>

                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; width:100%;">Nenhum produto cadastrado ainda.</p>
            <?php endif; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
    <div style="text-align: center; margin-bottom: 80px; margin-top: 30px;">
        <a href="produtos.php" style="background: #003366; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;">
            Ver todos os produtos
        </a>
    </div>

    <h2 class="section-title">Nossos Fornecedores</h2>
    <div style="text-align: center; margin-bottom: 50px;">
        <img src="assets/img/parceiros.png" alt="Parceiros Universo Vedações" class="parceiros-img">
    </div>
    
</div>
<section class="secao-contato-mapa" id="localizacao">
    <div class="container">
        
        <h2 class="titulo-contato">Contato e Localização</h2>

        <div class="contato-grid">
            
            <div class="coluna-info">
                <h3>Entre em Contato Conosco</h3>
                <p>Tem alguma dúvida sobre peças ou precisa de uma vedação específica? Entre em contato pelos nossos canais ou venha nos visitar.</p>
                
                <ul class="lista-contato">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Rua Tupis 1571 - Barro Preto<br>Porto Alegre - RS</span>
                    </li>
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <span>(00) 9999-9999 / (00) 9999-9999</span>
                    </li>
                    <li>
                        <i class="fab fa-whatsapp"></i>
                        <a href="https://api.whatsapp.com/send?l=pt&phone=559999999999" target="_blank">
                            (00) 9999-9999 (Clique para falar)
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:email@gmail.com">email@gmail.com</a>
                    </li>
                </ul>
            </div>

            

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  var swiper = new Swiper(".mySwiper", {
    slidesPerView: 1, 
    spaceBetween: 20, 
    loop: true,       
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      640: {
        slidesPerView: 1, 
        spaceBetween: 20,
      },
      768: {
        slidesPerView: 2, 
        spaceBetween: 30,
      },
      1024: {
        slidesPerView: 3, 
        spaceBetween: 40,
      },
    },
  });
</script>