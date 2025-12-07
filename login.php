<?php
require 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = "Please fill in all fields. يرجى تعبئة جميع الحقول.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, password_hash FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($userId, $userName, $hash);

        if ($stmt->fetch()) {
            if (password_verify($password, $hash)) {
                $_SESSION['user_id']   = $userId;
                $_SESSION['user_name'] = $userName;
                header("Location: dashboard.php");
                exit;
            } else {
                $errors[] = "Incorrect password. كلمة المرور غير صحيحة.";
            }
        } else {
            $errors[] = "Account not found. لا يوجد حساب بهذا البريد.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Login / تسجيل الدخول</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: "Tahoma", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f9fafb;
        }
        .page-container {
            max-width: 380px;
            margin: 30px auto;
            padding: 0 12px;
        }
        .card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15,23,42,0.15);
            padding: 18px 20px;
        }
        .card h2 {
            margin: 0 0 8px;
            font-size: 20px;
        }
        .card p.sub {
            margin: 0 0 14px;
            font-size: 13px;
            color: #6b7280;
        }
        label {
            display: block;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: 600;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 10px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            background: #f9fafb;
        }
        input:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 2px rgba(37,99,235,0.25);
            background: #ffffff;
        }
        button {
            width: 100%;
            padding: 9px;
            border-radius: 999px;
            border: none;
            background: #2563eb;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            box-shadow: 0 2px 10px rgba(37,99,235,0.4);
        }
        button:hover {
            background: #1d4ed8;
        }
        .errors {
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 8px;
            padding: 8px 10px;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .footer-link {
            margin-top: 10px;
            font-size: 13px;
            text-align: center;
        }
        .footer-link a {
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>
<body class="lang-en">
    <?php include 'navbar.php'; ?>

    <div class="page-container">
        <div class="card">
            <h2>
                <i class="fa-solid fa-right-to-bracket"></i>
                <span class="text-en">Login</span>
                <span class="text-ar">تسجيل الدخول</span>
            </h2>
            <p class="sub">
                <span class="text-en">Enter your email and password to access the dashboard.</span>
                <span class="text-ar">أدخل بريدك وكلمة المرور للوصول إلى لوحة التتبع.</span>
            </p>

            <?php if (!empty($errors)): ?>
                <div class="errors">
                    <?php foreach ($errors as $err): ?>
                        <div>- <?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="login.php">
                <label>
                    <span class="text-en">Email</span>
                    <span class="text-ar">البريد الإلكتروني</span>
                </label>
                <input type="email" name="email" required
                       value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                <label>
                    <span class="text-en">Password</span>
                    <span class="text-ar">كلمة المرور</span>
                </label>
                <input type="password" name="password" required>

                <button type="submit">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <span class="text-en">Login</span>
                    <span class="text-ar">تسجيل الدخول</span>
                </button>
            </form>

            <div class="footer-link">
                <span class="text-en">
                    Don't have an account?
                    <a href="register.php">Register</a>
                </span>
                <span class="text-ar">
                    ليس لديك حساب؟
                    <a href="register.php">إنشاء حساب</a>
                </span>
            </div>
        </div>
    </div>
</body>
</html>

