<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: contact.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>お問い合わせフォーム-確認画面</title>
</head>

<body>
  <header>
    <h2>お問い合わせフォーム-確認画面</h2>
  </header>
  <main>
    <aside>
      <ul>
        <li><a href="#">トップページ</a></li>
        <li><a href="#">人気投稿</a></li>
        <li><a href="#">エンジニアおすすめ商品</a></li>
        <li><a href="#">エンジニアおすすめ記事</a></li>
        <li><a href="#">投稿ページ</a></li>
      </ul>
    </aside>
    <form action="send.php" method="post">
      <table>
        <tr>
          <th>名前</th>
          <td> <?php echo htmlspecialchars($_POST["name"]); ?></td>
        </tr>
        <tr>
          <th>会社名</th>
          <td> <?php echo htmlspecialchars($_POST["companyName"]); ?></td>
        </tr>
        <tr>
          <th>メールアドレス</th>
          <td> <?php echo htmlspecialchars($_POST["email"]); ?></td>
        </tr>
        <tr>
          <th>年齢</th>
          <td> <?php echo htmlspecialchars($_POST["age"]); ?></td>
        </tr>
        <tr>
          <th>お問い合わせ内容</th>
          <td> <?php echo htmlspecialchars($_POST["message"]); ?></td>
        </tr>
      </table>
      <!-- Hidden fields -->
      <input type="hidden" name="name" id="name" value="<?php echo htmlspecialchars($_POST["name"]); ?>">
      <input type="hidden" name="companyName" id="companyName" value="<?php echo htmlspecialchars($_POST["companyName"]); ?>">
      <input type="hidden" name="email" id="email" value="<?php echo htmlspecialchars($_POST["email"]); ?>">
      <input type="hidden" name="age" id="age" value="<?php echo htmlspecialchars($_POST["age"]); ?>">
      <input type="hidden" name="message" id="message" value="<?php echo htmlspecialchars($_POST["message"]); ?>">
      <div id="button-container">
        <input type="submit" name="submit" id="submitBtn" value="送信">
        <input type="button" onclick="history.back();" id="backBtn" value="戻る">
      </div>
    </form>

  </main>
  <footer>

  </footer>
</body>
</html>