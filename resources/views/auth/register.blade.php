
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #dce9f8;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 7px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0,0,0,.13);
        }

        .register-header {
            background: #172b4d;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 25px;
            font-weight: bold;
        }

        .register-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            color: #333;
            font-size: 14px;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d5dbe3;
            border-radius: 4px;
            font-size: 14px;
        }

        .register-button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 4px;
            background: #172b4d;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        .register-button:hover {
            background: #263f68;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .back-login {
            text-align: center;
            margin-top: 20px;
        }

        .back-login a {
            color: #2874bd;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="register-header">Register</div>

        <div class="register-body">

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                        placeholder="Minimal 8 karakter" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="register-button">
                    Daftar
                </button>
            </form>

            <div class="back-login">
                <a href="{{ route('login') }}">Sudah punya akun? Login</a>
            </div>

        </div>
    </div>
</body>
</html>
