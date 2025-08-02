<?php
$botToken = getenv("BOT_TOKEN");
$adminId = getenv("ADMIN_ID"); // comma-separated
$adminIds = explode(",", $adminId);

$update = json_decode(file_get_contents("php://input"), true);
$chatId = $update["message"]["chat"]["id"];
$message = $update["message"]["text"] ?? "";
$username = $update["message"]["from"]["username"] ?? "User";

if ($message === "/start") {
    $reply = "👋 Welcome to the bot!\nSend your screenshot or message for verification.";
    file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=" . urlencode($reply));
} else {
    $log = [
        "user" => $username,
        "id" => $chatId,
        "message" => $message,
        "timestamp" => date("Y-m-d H:i:s")
    ];
    file_put_contents("users.json", json_encode($log, JSON_PRETTY_PRINT));

    foreach ($adminIds as $admin) {
        file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$admin&text=" . urlencode("📩 From @$username ($chatId): $message"));
    }

    file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=" . urlencode("✅ Message received! Admin will verify soon."));
}
?>