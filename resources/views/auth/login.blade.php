
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Backend</title>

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

        .login-container {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 7px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.13);
        }

        .login-header {
            background: #172b4d;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 25px;
            font-weight: bold;
        }

        .login-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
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
            background: #fff;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #496b9b;
            box-shadow: 0 0 3px rgba(73, 107, 155, 0.3);
        }

        .login-button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 4px;
            background: #172b4d;
            color: white;
            font-size: 15px;
            cursor: pointer;
            margin-top: 4px;
        }

        .login-button:hover {
            background: #263f68;
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-home a {
            color: #2874bd;
            font-size: 14px;
            text-decoration: underline;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-bottom: 15px;
        }

        @media (max-width: 480px) {
            .login-body {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-header">
            Login 
        </div>

        <div class="login-body">

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Login
                </button>
            </form>

            <div class="back-home">
                <a href="{{ url('/') }}">Kembali ke Home</a>
            </div>

        </div>
    </div>

</body>
</html>
