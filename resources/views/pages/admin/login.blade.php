<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Lost & Found Kampus</title>
    <x-brand-favicon />
    <x-google-fonts />
    @vite(['resources/css/app.css'])

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
            background:
                radial-gradient(circle at 12% 10%, rgb(245 158 11 / 12%), transparent 30%),
                radial-gradient(circle at 90% 90%, rgb(91 33 182 / 12%), transparent 34%),
                #f8fafc;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 36px;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow: 0 24px 70px rgb(15 23 42 / 10%);
        }

        .logo {
            text-align: center;
            margin-bottom: 28px;
        }

        .logo h1 {
            color: #0f172a;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .logo img {
            display: block;
            width: 72px;
            height: 72px;
            margin: 0 auto 12px;
        }

        .logo p {
            color: #64748b;
            font-size: 14px;
            margin-top: 6px;
        }

        .admin-label {
            text-align: center;
            margin-bottom: 25px;
        }

        .admin-label span {
            background: #f5f3ff;
            color: #5b21b6;
            padding: 7px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: .08em;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #475569;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: border-color .16s ease, box-shadow .16s ease;
        }

        input:focus {
            outline: none;
            border-color: #5b21b6;
            box-shadow: 0 0 0 3px rgb(91 33 182 / 14%);
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: #5b21b6;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
            box-shadow: 0 6px 16px rgb(91 33 182 / 20%);
            transition: background-color .16s ease, transform .16s ease, box-shadow .16s ease;
        }

        button:hover {
            background: #6d28d9;
            transform: translateY(-1px);
            box-shadow: 0 9px 22px rgb(91 33 182 / 24%);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #5b21b6;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 28px 22px;
                border-radius: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="logo">
            <img src="{{ asset('images/campus-find-logo.svg') }}" alt="">
            <h1>Campus Find</h1>
            <p>Portal Kehilangan & Penemuan Barang Kampus</p>
        </div>

        <div class="admin-label">
            <span>LOGIN ADMIN</span>
        </div>

        <form>

            <div class="form-group">
                <label for="email">Email Admin</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email admin"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                >
            </div>

            <button type="submit">
                Masuk sebagai Admin
            </button>

        </form>

        <div class="back-link">
            <a href="/login">Kembali ke Login User</a>
        </div>

    </div>

</body>
</html>