<?php
include 'telegram_config.php';

function sendTelegramMessage($message) {
    global $telegram_token, $telegram_chat_id;
    $url = "https://api.telegram.org/bot$telegram_token/sendMessage";
    $data = [
        'chat_id' => $telegram_chat_id,
        'text'    => $message
    ];
    file_get_contents($url . "?" . http_build_query($data));
}
?>
