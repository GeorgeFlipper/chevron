<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Restricted Access</title>
    <style>
        body {
            margin: 0;
            font-family: system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)),
                url('/images/access-bg.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(4px);
            padding: 2rem;
            width: 100%;
            max-width: 380px;
            border-radius: 12px;
            box-shadow: 0 20px 30px rgba(0,0,0,.3);
        }

        h1 { margin-bottom: .25rem; }
        p { color: #6b7280; margin-bottom: 1.5rem; }

        input, button {
            width: 100%;
            padding: .6rem;
            border-radius: 8px;
        }

        input {
            border: 1px solid #d1d5db;
            margin-bottom: 1rem;
        }

        button {
            background: #4f46e5;
            border: none;
            color: white;
            cursor: pointer;
        }

        button:hover { background: #4338ca; }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: .6rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>Authorization Required</h1>
    <p>Please enter your access code</p>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('access.code.verify') }}">
        @csrf
        <input type="password" name="code" placeholder="Access code" required autofocus>
        <button type="submit">Continue</button>
    </form>
</div>

</body>
</html>
