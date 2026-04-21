<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: contact.php");
  exit;
}

$name = $_POST["name"] ?? "";
$companyName = $_POST["companyName"] ?? "";
$email = $_POST["email"] ?? "";
$age = $_POST["age"] ?? "";
$message = $_POST["message"] ?? "";

// Validation
if ($name === "" || $companyName === "" || $email === "" || $age === "" || $message === "") {
  $resultMessage = "入力データが不足しています。";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $resultMessage = "メールアドレスの形式が正しくありません。";
} else {
  mb_language("Japanese");
  mb_internal_encoding("UTF-8");

  $to = "yuldi86@gmail.com";
  $subject = "お問い合わせフォームからのメッセージ";

  $body = "名前: {$name}\n";
  $body .= "会社名: {$companyName}\n";
  $body .= "メールアドレス: {$email}\n";
  $body .= "年齢: {$age}\n\n";
  $body .= "お問い合わせ内容:\n{$message}\n";

  $headers = "From: yuldi86@gmail.com\r\n";
  $headers .= "Reply-To: {$email}\r\n";

  if (mb_send_mail($to, $subject, $body, $headers)) {
    $resultMessage = "メールの送信に成功しました。";
  } else {
    $resultMessage = "メールの送信に失敗しました。";
  }
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>お問い合わせフォーム-送信完了画面</title>
</head>

<body>
  <h1>お問い合わせフォーム-送信完了画面</h1>
  <p><?php echo htmlspecialchars($resultMessage, ENT_QUOTES, 'UTF-8'); ?></p>
  <a href="contact.php">お問い合わせフォームに戻る</a>
</body>

</html>