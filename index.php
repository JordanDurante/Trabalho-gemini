<?php

// Roteador simples
$request_uri = explode('?', $_SERVER['REQUEST_URI'], 2)[0];

function view($path, $data = []) {
    $title = $data['title'] ?? 'Projeto Web';
    $view_content = "views/{$path}.php";
    
    // Passa as variáveis para o escopo do layout
    extract($data);

    ob_start();
    require $view_content;
    $content = ob_get_clean();

    require "views/layout.php";
}

switch ($request_uri) {
    case '/':
        view('home', ['title' => 'Página Inicial']);
        break;
    case '/enviar':
        view('enviar', ['title' => 'Enviar Arquivo']);
        break;
    case '/relatorio':
        view('relatorio', ['title' => 'Relatório']);
        break;
    case '/upload':
        require 'controllers/ArquivoController.php';
        $controller = new ArquivoController();
        $controller->envia_nota();
        break;
    default:
        http_response_code(404);
        view('404', ['title' => 'Não Encontrado']);
        break;
}
