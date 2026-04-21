<?php

?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    .blue {
      background-color: blue;
    }

    .red {
      background-color: red;
    }

    .yellow {
      background-color: yellow;
    }

    .gray {
      background-color: gray;
    }

    table,
    th,
    td {
      border: 3px solid black;
    }

    input {
      width: 20em;
    }

    textarea {
      width: 20em;
    }

    #submitBtn {
      width: 5rem;
    }
  </style>
  <title>お問い合わせフォーム</title>
</head>

<body>
  <header>
    <h2>お問い合わせフォーム</h2>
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
    <form id="form" action="confirm.php" method="POST">
      <table>
        <tr>
          <th>名前</th>
          <td><input type="text" name="name" id="name"></td>
        </tr>
        <tr>
          <th>会社名</th>
          <td><input type="text" name="companyName" id="companyName"></td>
        </tr>
        <tr>
          <th>メールアドレス</th>
          <td><input type="email" name="email" id="email"></td>
        </tr>
        <tr>
          <th>年齢</th>
          <td><input type="number" name="age" id="age"></td>
        </tr>
        <tr>
          <th>お問い合わせ内容</th>
          <td><textarea name="message" id="message" placeholder="お問い合わせ内容"></textarea></td>
        </tr>
      </table>
      <div id="btnContainer">
        <input type="submit" name="submit" id="submitBtn" value="送信">
      </div>
    </form>
  </main>
  <footer>
    <p>横のボタンを押すとfooterの背景色が変わります。</p>
    <button id="bgcChangeBtn">押してみてね！</button>
  </footer>
  <script src="style.js"></script>
</body>

</html>