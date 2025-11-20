<?php

class ArquivoController
{
    /**
     * Recebe o arquivo enviado pelo formulário e o processa.
     * O arquivo estará disponível na superglobal $_FILES.
     */
    public function envia_nota()
    {
        // Verifica se o formulário foi enviado e se há um arquivo
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['arquivo'])) {
            
            // Exibe as informações do arquivo recebido
            // A superglobal $_FILES contém todos os detalhes do upload.
            echo "<h1>Arquivo Recebido</h1>";
            echo "<pre>";
            print_r($_FILES['arquivo']);
            echo "</pre>";

            echo '<a href="/enviar" class="btn btn-secondary">Enviar Outro Arquivo</a>';
            echo '<a href="/" class="btn" style="margin-top:1rem;">Voltar para o Início</a>';

        } else {
            // Se não houver arquivo, redireciona de volta para a página de envio
            header('Location: /enviar');
            exit;
        }
    }
}
