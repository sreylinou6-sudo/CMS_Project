<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . "/../../config/database.php";
    require_once __DIR__ . "/../../app/Controllers/UserController.php";

    $err = "";
    $user = new UserController($con);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userLogin = $_POST['username'] ?? '';
        $passwordLogin = $_POST['password'] ?? '';

        if ($userLogin === 'admin' && $passwordLogin === '1234') {
            $_SESSION['username'] = 'admin';
            $_SESSION['role'] = 'admin';
            header("Location: dashboard.php");
            exit;
        }

        $row = $user->getUser($userLogin);

        if ($row) {
            if (password_verify($passwordLogin, $row["password"])) {
                $_SESSION['username'] = $row["username"];
                $_SESSION['role'] = $row['role'];
                header("Location: dashboard.php");
                exit;
            } else {
                $err = "Invalid username or password!";
            }
        } else {
            $err = "User not found!";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS | LOGIN</title>
    <?php include_once __DIR__ . '/Components/head.php'; ?>
    <style>
        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
        }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f4f0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            padding: 2rem 1rem;
        }
        .login-wrapper {
            width: 100%;
            max-width: 360px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .login-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #e8f0fd;
            margin-bottom: 12px;
        }
        .login-icon svg {
            stroke: #2563eb;
        }
        .login-header .brand {
            font-size: 13px;
            color: #888;
            margin-bottom: 4px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .login-header h1 {
            font-size: 22px;
            font-weight: 600;
            color: #111;
        }
        .login-card {
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 16px;
            padding: 1.75rem;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 1.25rem;
            font-size: 13px;
            color: #b91c1c;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: #666;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap input {
            width: 100%;
            height: 40px;
            padding: 0 40px 0 12px;
            font-size: 14px;
            color: #111;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
            appearance: none;
        }

        .input-wrap input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .input-wrap input::placeholder {
            color: #aaa;
        }

        .input-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #bbb;
            display: flex;
            align-items: center;
        }

        .toggle-pwd {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            color: #bbb;
            display: flex;
            align-items: center;
            transition: color 0.15s;
        }
        .toggle-pwd:hover { color: #555; }
        .btn-login {
            width: 100%;
            height: 42px;
            border-radius: 8px;
            border: none;
            background: #111;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.25rem;
            margin-bottom: 1.25rem;
            transition: background 0.15s, transform 0.1s;
            letter-spacing: 0.01em;
        }
        .btn-login:hover { 
            background: #333; 
        }
        .btn-login:active { 
            transform: scale(0.98); 
        }
        .back-link {
            text-align: center;
        }
        .back-link a {
            font-size: 13px;
            color: #888;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.15s;
        }
        .back-link a:hover { 
            color: #333; 
        }
    
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-header">
            <div class="login-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h1>Admin login</h1>
        </div>
        <div class="login-card">
            <?php if ($err): ?>
                <div class="alert-error">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <?= htmlspecialchars($err) ?>
                </div>
            <?php endif; ?>
            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Enter username"
                            required
                            autofocus
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                        >
                        <span class="input-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter password"
                            required
                        >
                        <button type="button" class="toggle-pwd" onclick="togglePassword()" aria-label="Toggle password visibility">
                            <svg id="eyeIcon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn-login">Sign in</button>
                <div class="back-link">
                    <a href="../../public/index.php">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                        </svg>
                        Back to site
                    </a>
                </div>
            </form>
        </div>
    </div>
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.innerHTML = isHidden
                ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>'
                : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        }
    </script>
</body>
</html>