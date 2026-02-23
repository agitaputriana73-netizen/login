<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query  = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['id']       = $row['id'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Password salah! Coba lagi ya~ 🙈";
        }
    } else {
        $error = "Username tidak ditemukan! 🤔";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✨ Login — Portal Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Nunito', sans-serif; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 25%, #ffeaa7 50%, #dfe6e9 100%);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; position: relative;
        }

        /* === BUBBLES === */
        .bubble {
            position: fixed; border-radius: 50%;
            animation: floatUp linear infinite; opacity: 0.15; z-index: 0;
        }
        @keyframes floatUp {
            0%   { transform: translateY(110vh) scale(0); opacity: 0; }
            10%  { opacity: 0.15; }
            90%  { opacity: 0.1; }
            100% { transform: translateY(-20vh) scale(1); opacity: 0; }
        }

        /* === STARS === */
        .deco { position: fixed; animation: twinkle 3s ease-in-out infinite; z-index: 0; font-size: 1.4rem; }
        @keyframes twinkle {
            0%,100% { opacity: 0.25; transform: scale(1) rotate(0deg); }
            50%     { opacity: 1; transform: scale(1.2) rotate(10deg); }
        }

        /* === CARD === */
        .login-wrapper { position: relative; z-index: 10; width: 100%; max-width: 460px; padding: 20px; }
        .card-login {
            background: rgba(255,255,255,0.93);
            backdrop-filter: blur(24px);
            border-radius: 32px;
            box-shadow: 0 24px 64px rgba(253,121,168,0.22), 0 0 0 1.5px rgba(255,255,255,0.6);
            padding: 44px 40px;
            position: relative; overflow: hidden;
        }
        .card-login::before {
            content: ''; position: absolute; top: -70px; right: -70px;
            width: 200px; height: 200px;
            background: linear-gradient(135deg, #ff9ff3, #ffeaa7);
            border-radius: 50%; opacity: 0.35; z-index: 0;
        }
        .card-login::after {
            content: ''; position: absolute; bottom: -50px; left: -50px;
            width: 150px; height: 150px;
            background: linear-gradient(135deg, #74b9ff, #a29bfe);
            border-radius: 50%; opacity: 0.3; z-index: 0;
        }
        .card-login > * { position: relative; z-index: 1; }

        .logo-wrap { text-align: center; margin-bottom: 6px; }
        .logo-icon { font-size: 56px; display: inline-block; animation: bounce 2.2s ease-in-out infinite; }
        @keyframes bounce {
            0%,100% { transform: translateY(0) rotate(-3deg); }
            50%     { transform: translateY(-12px) rotate(3deg); }
        }

        .title {
            font-size: 1.65rem; font-weight: 900;
            background: linear-gradient(135deg, #fd79a8, #a29bfe);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text; text-align: center; margin-bottom: 4px;
        }
        .subtitle { text-align: center; color: #b2bec3; font-size: 0.83rem; font-weight: 600; margin-bottom: 30px; }

        .form-label { font-weight: 800; color: #636e72; font-size: 0.82rem; margin-bottom: 7px; letter-spacing: 0.3px; }
        .input-wrap { position: relative; }
        .input-emoji { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-size: 1rem; z-index: 2; }
        .form-control {
            border-radius: 14px; border: 2.5px solid #f0f0f0;
            padding: 12px 16px 12px 42px;
            font-size: 0.92rem; font-weight: 600;
            transition: all 0.3s ease; background: #fafafa; color: #2d3436;
        }
        .form-control:focus {
            border-color: #fd79a8; box-shadow: 0 0 0 4px rgba(253,121,168,0.13);
            background: white; outline: none;
        }
        .form-control::placeholder { color: #dfe6e9; font-weight: 500; }

        .btn-login {
            background: linear-gradient(135deg, #fd79a8, #e84393);
            border: none; border-radius: 16px; padding: 14px;
            font-weight: 900; font-size: 1rem; color: white; width: 100%;
            box-shadow: 0 8px 24px rgba(253,121,168,0.45);
            letter-spacing: 0.5px; cursor: pointer; transition: all 0.3s ease;
            margin-top: 4px;
        }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(253,121,168,0.55); }
        .btn-login:active { transform: translateY(0); }

        .alert-cute {
            background: linear-gradient(135deg, #fff0f3, #ffe8f0);
            border: 2px solid #ffb3c6; border-radius: 14px;
            color: #c0392b; font-weight: 700; font-size: 0.87rem;
            text-align: center; padding: 12px 16px; margin-bottom: 16px;
            animation: shake 0.4s ease;
        }
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            25%     { transform: translateX(-6px); }
            75%     { transform: translateX(6px); }
        }

        .hint-box {
            background: linear-gradient(135deg, #e8f4fd, #eaf3ff);
            border-radius: 14px; padding: 11px 16px; text-align: center; margin-top: 18px;
            border: 1.5px solid #d0eaff;
        }
        .hint-box small { color: #74b9ff; font-weight: 800; font-size: 0.8rem; }

        .divider {
            display: flex; align-items: center; gap: 10px; margin: 20px 0 16px;
            color: #dfe6e9; font-size: 0.78rem; font-weight: 700;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 2px; background: #f0f0f0; border-radius: 2px; }
    </style>
</head>
<body>

<div class="bubble" style="width:90px;height:90px;background:#fd79a8;left:8%;animation-duration:13s;animation-delay:0s;"></div>
<div class="bubble" style="width:55px;height:55px;background:#74b9ff;left:28%;animation-duration:9s;animation-delay:2s;"></div>
<div class="bubble" style="width:120px;height:120px;background:#a29bfe;left:58%;animation-duration:16s;animation-delay:4s;"></div>
<div class="bubble" style="width:65px;height:65px;background:#fdcb6e;left:76%;animation-duration:11s;animation-delay:1s;"></div>
<div class="bubble" style="width:80px;height:80px;background:#00cec9;left:88%;animation-duration:14s;animation-delay:6s;"></div>

<div class="deco" style="top:8%;left:5%;animation-delay:0s;">⭐</div>
<div class="deco" style="top:18%;right:7%;animation-delay:1s;">✨</div>
<div class="deco" style="bottom:14%;left:7%;animation-delay:2s;">🌸</div>
<div class="deco" style="bottom:22%;right:5%;animation-delay:0.5s;">💫</div>
<div class="deco" style="top:48%;left:2%;animation-delay:1.5s;">🦋</div>
<div class="deco" style="top:70%;right:3%;animation-delay:2.5s;">🌷</div>

<div class="login-wrapper">
    <div class="card-login">
        <div class="logo-wrap"><span class="logo-icon">🏫</span></div>
        <div class="title">Portal Admin Sekolah</div>
        <p class="subtitle">Masuk untuk mengelola data siswa ✨</p>

        <?php if ($error): ?>
            <div class="alert-cute"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">USERNAME</label>
                <div class="input-wrap">
                    <span class="input-emoji">👤</span>
                    <input type="text" name="username" class="form-control"
                           placeholder="Masukkan username kamu~" required autocomplete="off">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">PASSWORD</label>
                <div class="input-wrap">
                    <span class="input-emoji">🔒</span>
                    <input type="password" name="password" class="form-control"
                           placeholder="Sssttt... rahasiakan ya~" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn-login">
                ✨ Masuk Sekarang ✨
            </button>
        </form>

        <div class="divider">info akun</div>
        <div class="hint-box">
            <small>💡 Username: <b>agita</b> &nbsp;|&nbsp; Password: <b>123</b></small>
        </div>
    </div>
</div>

</body>
</html>
