<?php
// Telegram config
$bot_token = "7112016030:AAHrbQ0mvLCa2pmvADS3WcsLSKZRZqkwKTc"; // replace with your real token
$channel_id = "@customer_notifier_bot";   // replace with your Telegram channel

$api_url = "https://api.telegram.org/bot$bot_token/sendPhoto";

// Fetch products JSON from your website
$json = file_get_contents("http://yourdomain.com/get_products.php");
$products = json_decode($json, true);

// Loop through and send each product to the Telegram channel
foreach ($products as $product) {
  $caption = "🛍️ <b>{$product['name']}</b>\n"
           . "💰 <b>{$product['price']} ETB</b>\n\n"
           . "{$product['description']}\n\n"
           . "📦 <b>Stock:</b> {$product['stock']} pcs";

  // Prepare request data
  $params = [
    'chat_id'    => $channel_id,
    'photo'      => $product['image_url'],
    'caption'    => $caption,
    'parse_mode' => 'HTML'
  ];

  // Send to Telegram
  $ch = curl_init($api_url);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $response = curl_exec($ch);
  curl_close($ch);

  // Optional: sleep(1); // delay between messages if needed
}

echo "✅ Products sent to Telegram channel.";
?>
