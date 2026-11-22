<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Employee | StyleEra Thrift</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            font-family: Arial, sans-serif;
            background: #f6f7f3;
            color: #24352b;
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
        }

        a {
            color: #285943;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin: 0 0 16px;
            padding: 9px 18px;
            border: 1px solid;
            border-radius: 40px;
            background:#0096FF ;
            color: black;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s;
        }

        .back-button:hover {
            background: #e4edde;
            text-decoration: none;
        }

        h1 {
            margin: 0 0 16px;
        }

        
        .notice {
            background: #e4edde;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        form {
            background: white;
            padding: 28px;
            border: 1px solid #dfe5da;
            border-radius: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1px solid #cbd6c6;
            border-radius: 30px;
            background: #fbfdfa;
            font: inherit;
            font-size: 15px;
            color: #24352b;
        }

        input:focus {
            border-color: #285943;
            background: #ffffff;
        }

        input:focus-visible {
            outline: 3px solid #bb792b;
            outline-offset: 2px;
        }

        .error {
            color: #b3261e;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 16px;
        }

        
        button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: 6px;
            padding: 13px 22px;
            border: 0;
            border-radius: 30px;
            background:  #0096FF;
            color: #ffffff;
            font: inherit;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.15s;
        }

        button:hover {
            background: #193d2d;
        }

        button:focus-visible {
            outline: 3px solid #bb792b;
            outline-offset: 2px;
        }
    </style>
</head>

<body>
    <main class="container">
        <a href="{{ route('admin.users.index') }}" class="back-button">
            Back to Users
        </a>

        <h1>Create Employee</h1>

        <div class="notice">
            This account will be created as an Employee.
            The employee will use the normal login page.
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required>

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit">
                Create Employee
            </button>
        </form>
    </main>
</body>
</html>