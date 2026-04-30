<?php
// contact.php - Hiroshift 業務サイト用
header('Content-Type: application/json; charset=utf-8');

error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

if (!$_POST) {
    echo json_encode(["success" => false, "message" => "POSTデータがありません"]);
    exit;
}

if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['message'])) {
    echo json_encode(["success" => false, "message" => "必須項目が入力されていません"]);
    exit;
}

$to = "info@hiroshift.com";
$subject = "【Hiroshift】無料相談 - " . $_POST['name'] . "様より";

$company = !empty($_POST['company']) ? $_POST['company'] : "（未記入）";

$message = "新サイトからお問い合わせを受け付けました。\n\n";
$message .= "━━━━━━━━━━━━━━━━━━━━\n";
$message .= "お名前: " . $_POST['name'] . "\n";
$message .= "会社名・屋号: " . $company . "\n";
$message .= "メールアドレス: " . $_POST['email'] . "\n";
$message .= "━━━━━━━━━━━━━━━━━━━━\n\n";
$message .= "【ご相談内容】\n";
$message .= $_POST['message'] . "\n";
$message .= "\n━━━━━━━━━━━━━━━━━━━━\n";
$message .= "送信元: hiroshift.com（新サイト・お問い合わせフォーム）\n";

$headers = "From: contact@hiroshift.com\r\n";
$headers .= "Reply-To: " . $_POST['email'] . "\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

$result = mail($to, $subject, $message, $headers);

if ($result) {
    echo json_encode(["success" => true, "message" => "お問い合わせを送信しました。返信までしばらくお待ちください。"]);
} else {
    echo json_encode(["success" => false, "message" => "送信に失敗しました。時間を置いて再度お試しください。"]);
}
?>
