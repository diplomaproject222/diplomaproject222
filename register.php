<?php
require 'db.php';

$errors = [];
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $phone === '' || $password === '' || $confirm === '') {
        $errors[] = "Please fill in all fields. يرجى تعبئة جميع الحقول.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format. البريد الإلكتروني غير صحيح.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match. كلمة المرور غير متطابقة.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters. كلمة المرور يجب أن تكون 6 أحرف على الأقل.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Email already exists. البريد الإلكتروني مسجل مسبقاً.";
        } else {
            $stmt->close();
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmtInsert = $conn->prepare("
                INSERT INTO users (name, email, phone, password_hash)
                VALUES (?, ?, ?, ?)
            ");
            $stmtInsert->bind_param("ssss", $name, $email, $phone, $hash);

            if ($stmtInsert->execute()) {
                $successMessage = "Account created successfully! تم إنشاء الحساب بنجاح.";
            } else {
                $errors[] = "Database error while creating account. حدث خطأ في حفظ البيانات.";
            }
            $stmtInsert->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Register / إنشاء حساب</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: "Tahoma", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #eef2ff;
        }
        .page-container {
            max-width: 420px;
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
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 10px;
            border-radius: 8px;
            border: 1px solid #cbd5f5;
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
        .success {
            background: #dcfce7;
            color: #166534;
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
                <i class="fa-solid fa-user-plus"></i>
                <span class="text-en">Register</span>
                <span class="text-ar">إنشاء حساب</span>
            </h2>
            <p class="sub">
                <span class="text-en">Create an account to access the tracking dashboard.</span>
                <span class="text-ar">قم بإنشاء حساب للوصول إلى لوحة تتبع المواقع.</span>
            </p>

            <?php if (!empty($errors)): ?>
                <div class="errors">
                    <?php foreach ($errors as $err): ?>
                        <div>- <?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($successMessage): ?>
                <div class="success">
                    <?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="register.php">
                <label>
                    <span class="text-en">Full Name</span>
                    <span class="text-ar">الاسم الكامل</span>
                </label>
                <input type="text" name="name" required
                       value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                <label>
                    <span class="text-en">Email</span>
                    <span class="text-ar">البريد الإلكتروني</span>
                </label>
                <input type="email" name="email" required
                       value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                <label>
                    <span class="text-en">Phone Number</span>
                    <span class="text-ar">رقم الهاتف</span>
                </label>
                <input type="text" name="phone" required
                       value="<?php echo htmlspecialchars($_POST['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                <label>
                    <span class="text-en">Password</span>
                    <span class="text-ar">كلمة المرور</span>
                </label>
                <input type="password" name="password" required>

                <label>
                    <span class="text-en">Confirm Password</span>
                    <span class="text-ar">تأكيد كلمة المرور</span>
                </label>
                <input type="password" name="confirm_password" required>

                <button type="submit">
                    <i class="fa-solid fa-user-check"></i>
                    <span class="text-en">Create Account</span>
                    <span class="text-ar">إنشاء الحساب</span>
                </button>
            </form>

            <div class="footer-link">
                <span class="text-en">
                    Already have an account?
                    <a href="login.php">Login</a>
                </span>
                <span class="text-ar">
                    لديك حساب بالفعل؟
                    <a href="login.php">تسجيل الدخول</a>
                </span>
            </div>
        </div>
    </div>
</body>
</html>

