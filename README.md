# Projeto Web Simples com PHP

Uma aplicação web básica desenvolvida em PHP puro, demonstrando funcionalidades como roteamento, upload de arquivos e um alternador de tema dinâmico (Modo Claro / Modo Escuro). O projeto é totalmente containerizado com Docker para facilitar a execução e o desenvolvimento.

## ✨ Funcionalidades

- **Roteamento Simples**: Um roteador `index.php` que direciona para as páginas corretas.
- **Upload de Arquivos**: Formulário para envio de arquivos que são processados via PHP.
- **Layout Responsivo**: A interface se adapta a telas de desktop e mobile.
- **Alternador de Tema**:
    - Botão para alternar entre Modo Claro (padrão) e Modo Escuro.
    - O ícone do botão muda (☀️/🌙) para refletir o tema atual.
    - A preferência de tema é salva no navegador (`localStorage`) e persiste ao recarregar a página.

## 🚀 Tecnologias Utilizadas

- **Backend**: PHP 8.2
- **Frontend**: HTML5, CSS3, JavaScript (ES6)
- **Servidor Web**: Apache (via imagem oficial do Docker)
- **Containerização**: Docker e Docker Compose

## ⚙️ Como Executar o Projeto

Existem duas maneiras de executar a aplicação: usando Docker (recomendado) ou um ambiente PHP local.

### Método 1: Usando Docker (Recomendado)

Este método garante que a aplicação funcione em um ambiente isolado e consistente, sem a necessidade de instalar PHP ou Apache diretamente na sua máquina.

**Pré-requisitos:**
- [Docker](https://www.docker.com/products/docker-desktop/) instalado e em execução.

**Passos:**
1.  Clone este repositório ou certifique-se de que todos os arquivos do projeto estão em um mesmo diretório.
2.  Abra um terminal na pasta raiz do projeto.
3.  Execute o seguinte comando para construir a imagem e iniciar o contêiner:
    ```bash
    docker-compose up -d
    ```
4.  A aplicação estará disponível no seu navegador em: **[http://localhost:8000](http://localhost:8000)**

**Comandos úteis do Docker:**
- Para parar a aplicação: `docker-compose down`
- Para ver os logs do servidor: `docker-compose logs -f`

---

### Método 2: Usando um Servidor PHP Local

Este método requer que você tenha o PHP instalado no seu sistema.

**Pré-requisitos:**
- [PHP](https://www.php.net/downloads) (versão 8.0 ou superior) instalado e acessível no PATH do seu sistema.

**Passos:**
1.  Abra um terminal na pasta raiz do projeto.
2.  Inicie o servidor embutido do PHP com o comando:
    ```bash
    php -S localhost:8000
    ```
3.  A aplicação estará disponível no seu navegador em: **[http://localhost:8000](http://localhost:8000)**

## 📂 Estrutura do Projeto

```
/
├── .htaccess             # Regras do Apache para o roteamento
├── Dockerfile            # Receita para construir a imagem Docker
├── docker-compose.yml    # Arquivo para gerenciar o contêiner
├── index.php             # Roteador principal da aplicação
├── instrucoes.txt        # Instruções geradas anteriormente
├── README.md             # Este arquivo
├── css/
│   └── style.css         # Folha de estilos (incluindo temas)
├── js/
│   └── theme.js          # Lógica para o alternador de tema
├── controllers/
│   └── ArquivoController.php # Processa o upload do arquivo
└── views/
    ├── 404.php           # Página de erro
    ├── enviar.php        # View do formulário de upload
    ├── home.php          # View da página inicial
    ├── layout.php        # Template principal da aplicação
    └── relatorio.php     # View da página de relatório
```
