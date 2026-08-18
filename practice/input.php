<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ユーザー登録(1/3)入力</title>
</head>
<!-- http://localhost:8000/7-4-3_hands-on/practice/input.php -->

<body>
    <form action="confirm.php" method="POST">
        <p>
            <label>お名前:</label>
            <input type="text" name="name" placeholder="テスト太郎" required>
        </p>
        <p>
            <label>メールアドレス:</label>
            <input type="email" name="email" placeholder="test@example.com">
        </p>
        <p>
            <label>年齢:</label>
            <input type="number" name="age" placeholder="30">
        </p>
        <button type="submit">確認画面へ</button>
    </form>
</body>

</html>