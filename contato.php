<?php 
require_once 'includes/conexao.php';
include 'includes/header.php'; 
?>

<h2 class="section-title">Fale Conosco</h2>
    <p style="text-align:center; color:#666; margin-bottom:40px;">Estamos prontos para atender sua solicitação. Preencha o formulário ou use nossos canais diretos.</p>

    <div class="contato-wrapper">
        
        <div class="contato-form">
            <h3>Envie uma mensagem</h3>
            
            <form id="formZap">
                <div class="form-group">
                    <label>Seu Nome:</label>
                    <input type="text" id="nome" required placeholder="Ex: João da Silva">
                </div>
                
                <div class="form-group">
                    <label>Assunto:</label>
                    <input type="text" id="assunto" required placeholder="Ex: Orçamento de Retentor">
                </div>
                
                <div class="form-group">
                    <label>Mensagem:</label>
                    <textarea id="mensagem" rows="5" required placeholder="Escreva sua dúvida aqui..."></textarea>
                </div>

                <button type="submit" class="btn-enviar"><i class="fab fa-whatsapp"></i> Enviar via WhatsApp</button>
            </form>
        </div>

        <div class="contato-info-box">
            <div class="coluna-info">
                <h3>Nossos Canais</h3>
                <ul class="lista-contato">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Rua Tupis 1571 - Barro Preto<br>Porto Alegre - RS</span>
                    </li>
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <span>(00) 9999-9999</span>
                    </li>
                    <li>
                        <i class="fab fa-whatsapp"></i>
                        <span>(00) 9999-9999</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>email@gmail.com</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

<script>
document.getElementById('formZap').addEventListener('submit', function(e) {
    e.preventDefault(); 
    
    var nome = document.getElementById('nome').value;
    var assunto = document.getElementById('assunto').value;
    var msg = document.getElementById('mensagem').value;
    
    var textoFinal = "Olá, me chamo *" + nome + "*. \n" +
                     "Assunto: *" + assunto + "* \n\n" +
                     msg;
                     
    var textoCodificado = encodeURIComponent(textoFinal);
    
    window.open("https://api.whatsapp.com/send?l=pt&phone=550000000000&text=" + textoCodificado, '_blank');
});
</script>

<?php include 'includes/footer.php'; ?>