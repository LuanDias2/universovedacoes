# Universo Vedações

Sistema web desenvolvido para a empresa **Universo Vedações**, especializada em retentores, anéis O-rings e reparações hidráulicas. O objetivo do projeto é modernizar a presença digital da marca, oferecendo um catálogo online interativo e gestão fácil de produtos.

# Nota de Privacidade e Segurança

**Importante:** Por questões de segurança e privacidade do cliente, este repositório contém **dados fictícios ou alterados**.

* O arquivo de conexão com o banco de dados (`conexao.php`) contendo senhas reais foi removido via `.gitignore`.
* As informações de contato (telefones, e-mails) e endereços presentes no código foram substituídos por dados de exemplo.
* A pasta de `uploads` contendo as imagens reais dos produtos não foi incluída para não expor propriedade intelectual e sobrecarregar o repositório.

# Funcionalidades

* **Página Inicial:** Banner interativo, slider de destaques e busca rápida.
* **Catálogo de Produtos:** Listagem completa com filtros de busca.
* **Painel Administrativo:**
    * Login seguro.
    * Cadastro e edição de produtos.
    * Upload de múltiplas fotos e vídeos.
    * Gestão de Catálogos em PDF.
* **Integração:** Botões de ação direta para o WhatsApp da empresa.
* **Responsividade:** Layout adaptado para telemóveis e tablets.

# Como rodar o projeto

1.  **Banco de Dados:**
    * Crie um banco de dados MySQL.
    * Crie as tabelas `produtos`, `midias` e `catalogos`.

2.  **Configuração:**
    * Renomeie o arquivo `includes/conexao.exemplo.php` para `includes/conexao.php`.
    * Edite o arquivo e insira as credenciais do seu banco de dados local.

3.  **Permissões:**
    * Certifique-se de criar a pasta `uploads/` na raiz do projeto.


**Desenvolvido com:** PHP, HTML5, CSS3, Javascript e MySQL.