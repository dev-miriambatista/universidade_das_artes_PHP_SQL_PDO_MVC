<?php

/**
 * Envia o e-mail de confirmação da inscrição pelo Resend.
 * Retorna false quando o serviço não está configurado ou recusa a mensagem;
 * os detalhes ficam apenas no log do servidor.
 */
function enviarEmailAdmissao(string $nome, string $email, string $curso): bool
{
    $apiKey = getenv('RESEND_API_KEY') ?: '';
    $from = getenv('RESEND_FROM_EMAIL') ?: '';

    if ($apiKey === '' || $from === '' || !function_exists('curl_init')) {
        error_log('Resend não configurado: defina RESEND_API_KEY e RESEND_FROM_EMAIL e habilite cURL.');
        return false;
    }

    $nomeSeguro = htmlspecialchars($nome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $cursoSeguro = htmlspecialchars($curso, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $html = <<<HTML
<div style="font-family:Arial,sans-serif;line-height:1.6;color:#30233f;max-width:620px">
  <h1 style="color:#653f88">Inscrição recebida</h1>
  <p>Olá, {$nomeSeguro}.</p>
  <p>A Universidade das Artes recebeu sua inscrição para o curso de <strong>{$cursoSeguro}</strong>.</p>
  <p>Em breve você receberá o edital, os horários das audições e os materiais de preparação para o vestibular.</p>
  <p>Os mestres já aguardam por você.</p>
  <p>Atenciosamente,<br>Universidade das Artes</p>
</div>
HTML;

    $payload = json_encode([
        'from' => $from,
        'to' => [$email],
        'subject' => 'Inscrição recebida — Universidade das Artes',
        'html' => $html,
        'text' => "Olá, {$nome}. Sua inscrição para {$curso} foi recebida pela Universidade das Artes.",
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $ch = curl_init('https://api.resend.com/emails');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => $payload,
    ]);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false || $httpCode < 200 || $httpCode >= 300) {
        error_log('Falha ao enviar e-mail pelo Resend. HTTP ' . $httpCode . '. ' . $curlError . ' ' . (string) $response);
        return false;
    }

    return true;
}
