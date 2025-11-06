<?php
// セッションを開始（CSRF対策などに使用可能）
session_start();

// 文字エンコーディングを設定
header('Content-Type: text/html; charset=UTF-8');

// エラーメッセージと成功メッセージを格納する変数
$errors = [];
$success = false;

// POSTリクエストの場合のみ処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 入力データを取得してサニタイズ
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // バリデーション
    if (empty($name)) {
        $errors[] = 'お名前を入力してください。';
    }

    if (empty($email)) {
        $errors[] = 'メールアドレスを入力してください。';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = '有効なメールアドレスを入力してください。';
    }

    if (empty($subject)) {
        $errors[] = '件名を入力してください。';
    }

    if (empty($message)) {
        $errors[] = 'メッセージを入力してください。';
    }

    // エラーがない場合の処理
    if (empty($errors)) {
        // ここで実際の処理を行います
        // 例: データベースに保存、メール送信など

        // メール送信の例（実際の環境に合わせて設定してください）
        /*
        $to = 'your-email@example.com'; // 受信先のメールアドレス
        $email_subject = 'お問い合わせ: ' . $subject;
        $email_body = "お名前: $name\n";
        $email_body .= "メールアドレス: $email\n\n";
        $email_body .= "メッセージ:\n$message\n";

        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (mail($to, $email_subject, $email_body, $headers)) {
            $success = true;
        } else {
            $errors[] = 'メールの送信に失敗しました。';
        }
        */

        // この例では、ログファイルに保存します
        $log_entry = date('Y-m-d H:i:s') . " | ";
        $log_entry .= "Name: $name | ";
        $log_entry .= "Email: $email | ";
        $log_entry .= "Subject: $subject | ";
        $log_entry .= "Message: " . str_replace(["\r\n", "\n", "\r"], ' ', $message) . "\n";

        // ログファイルに追記
        if (file_put_contents('contact_log.txt', $log_entry, FILE_APPEND | LOCK_EX)) {
            $success = true;
        } else {
            $errors[] = 'データの保存に失敗しました。';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ - 送信結果</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .message {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .message.success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .message.error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .error-list {
            margin: 10px 0;
            padding-left: 20px;
        }

        .back-btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-top: 20px;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .success-icon {
            font-size: 48px;
            text-align: center;
            margin-bottom: 20px;
        }

        .info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }

        .info strong {
            color: #333;
            display: block;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($success): ?>
            <div class="success-icon">✓</div>
            <h1>送信完了</h1>
            <div class="message success">
                <strong>お問い合わせありがとうございます！</strong><br>
                お問い合わせを受け付けました。内容を確認次第、ご連絡させていただきます。
            </div>

            <div class="info">
                <strong>受付内容:</strong>
                お名前: <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?><br>
                メールアドレス: <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?><br>
                件名: <?php echo htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'); ?>
            </div>

            <a href="contact.html" class="back-btn">フォームに戻る</a>

        <?php elseif (!empty($errors)): ?>
            <h1>エラーが発生しました</h1>
            <div class="message error">
                <strong>以下のエラーを修正してください:</strong>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <a href="contact.html" class="back-btn">フォームに戻る</a>

        <?php else: ?>
            <h1>お問い合わせフォーム</h1>
            <div class="message error">
                不正なアクセスです。
            </div>

            <a href="contact.html" class="back-btn">フォームに戻る</a>
        <?php endif; ?>
    </div>
</body>
</html>
