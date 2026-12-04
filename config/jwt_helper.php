<?php
// Chave secreta super segura (mantenha isso em segredo absoluto!)
define('JWT_SECRET', 'caradmindepau123');

// Função para gerar o token JWT
function criarJWT($payload) {
    $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    
    // Define a validade do token (ex: expira em 2 horas)
    $payload['exp'] = time() + (2 * 60 * 60); 
    
    // Codifica para Base64Url
    $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
    $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode(json_encode($payload)));
    
    // Cria a assinatura digital criptografada
    $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, JWT_SECRET, true);
    $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
    
    return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
}

// Função para validar o token que vem nas requisições
function validarJWT() {
    $headers = getallheaders();
    
    // Verifica se o cabeçalho Authorization foi enviado
    if (!isset($headers['Authorization'])) {
        http_response_code(401);
        echo json_encode(["erro" => "Token de autenticação não fornecido."]);
        exit;
    }
    
    // Extrai o token do formato "Bearer <token>"
    $matches = [];
    if (!preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
        http_response_code(401);
        echo json_encode(["erro" => "Formato de token inválido."]);
        exit;
    }
    
    $jwt = $matches[1];
    $tokenParts = explode('.', $jwt);
    
    if (count($tokenParts) !== 3) {
        http_response_code(401);
        echo json_encode(["erro" => "Token inválido."]);
        exit;
    }
    
    list($header, $payload, $signature) = $tokenParts;
    
    // Refaz a assinatura para conferir se o token é legítimo
    $validSignature = hash_hmac('sha256', $header . "." . $payload, JWT_SECRET, true);
    $base64UrlValidSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($validSignature));
    
    if ($base64UrlValidSignature !== $signature) {
        http_response_code(401);
        echo json_encode(["erro" => "Assinatura do token inválida (Acesso negado)."]);
        exit;
    }
    
    $dadosPayload = json_decode(base64_decode($payload), true);
    
    // Verifica se o token já expirou
    if ($dadosPayload['exp'] < time()) {
        http_response_code(401);
        echo json_encode(["erro" => "Token expirado. Faça login novamente."]);
        exit;
    }
    
    return $dadosPayload; // Retorna os dados do usuário logado se estiver tudo OK
}
