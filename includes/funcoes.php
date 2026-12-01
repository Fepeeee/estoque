
<?php

// Impede que o navegador leia um texto como código
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

//Proteção contra CSRF 
//Incluir dentro de todo <form>

//Retorna o <input> ocult com o token CSRF
function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . token_csrf() . '">';
}

//Gerar token CSRF
function token_csrf():string
{
    if(empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

//Validar token CSRF
function validar_csrf():void
{
    if(!hash_equals(token_csrf(), post('csrf'))){
        http_response_code(403);
        exit('Requisição inválida. Volte, a página e tente novamente')
    }
    }