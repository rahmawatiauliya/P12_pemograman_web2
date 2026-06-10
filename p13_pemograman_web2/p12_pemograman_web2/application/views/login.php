<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System - Pemograman Web 2</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg: #f8fafc;
            --text: #1e293b;
            --glass: rgba(255, 255, 255, 0.8);
        }

        body {
            font-family: 'Outfit', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #e0e7ff 0%, #f1f5f9 100%);
            color: var(--text);
        }

        .login-box {
            background: var(--glass);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            width: 350px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: transform 0.3s ease;
        }

        .login-box:hover {
            transform: translateY(-5px);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 25px;
            font-weight: 600;
            text-align: center;
            color: var(--primary);
            letter-spacing: -0.025em;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #64748b;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-sizing: border-box;
            font-family: inherit;
            transition: all 0.2s;
            background: rgba(255, 255, 255, 0.9);
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .error {
            color: #ef4444;
            font-size: 12px;
            margin-top: 5px;
        }

        .alert-error {
            background-color: #fef2f2;
            color: #991b1b;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 14px;
            border: 1px solid #fee2e2;
            text-align: center;
        }

        .info-box {
            background-color: #f0f9ff;
            border: 1px solid #e0f2fe;
            color: #075985;
            padding: 15px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .info-box strong {
            color: #0369a1;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: var(--primary);
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 10px;
            font-family: inherit;
            font-weight: 600;
            font-size: 16px;
            transition: background 0.2s, transform 0.1s;
        }

        button:hover {
            background-color: var(--primary-hover);
        }

        button:active {
            transform: scale(0.98);
        }

        .footer-note {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="login-box">
        <h2>Login</h2>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert-error"><?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>

        <form action="<?php echo site_url('auth'); ?>" method="post">
            <div class="form-group">
                <label>Username</label>
                <input autocomplete="off" type="text" name="username" value="<?php echo set_value('username'); ?>"
                    placeholder="Masukkan username">
                <div class="error"><?php echo form_error('username'); ?></div>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input autocomplete="off" type="password" name="password" placeholder="Masukkan password">
                <div class="error"><?php echo form_error('password'); ?></div>
            </div>
            <button type="submit" style="margin-bottom: 25px;">Sign In</button>
        </form>

        <!-- Note for User moved to bottom -->
        <div class="info-box" style="margin-bottom: 0;">
            <strong>💡 Info Login:</strong><br>
            Username: <code>admin</code> | Password: <code>admin123</code>
        </div>

        <div class="footer-note">
            &copy; <?php echo date('Y'); ?> Pemograman Web 2
        </div>
    </div>
</body>

</html>