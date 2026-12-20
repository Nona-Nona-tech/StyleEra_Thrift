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

        .button {
            display: inline-block;
            margin: 0 0 16px;
            padding: 9px 16px;
            border: 1px solid #365f7d;
            border-radius: 20px;
            background: #365f7d;
            color: #ffffff;
            font: inherit;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s;
        }

        .button:hover {
            background: #294b65;
        }

        .button:focus-visible {
            outline: 3px solid #4a7fa7;
            outline-offset: 3px;
        }

        h1 {
            margin: 0 0 16px;
            color: #365f7d;
        }

        .notice {
            background: #e8f0f7;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        form {
            background: white;
            padding: 28px;
            border: 1px solid #dce4eb;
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
            border: 2px solid #cbd6c6;
            border-radius: 30px;
            background: #fbfdfa;
            font: inherit;
            font-size: 15px;
            color: #24352b;
            transition: border-color 0.15s;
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
            background: #365f7d;
            color: #ffffff;
            font: inherit;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.15s;
        }
    </style>
</head>

<body>
    <main class="container">
        <a href="{{ route('admin.employees.index') }}" class="button">Back to Employees</a>

        <h1>Create Employee</h1>

        <div class="notice">
            This account will be created as an Employee.
            The employee will use the normal login page.
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" autocomplete="off">
            @csrf

            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="off" required>

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="off" required>

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required>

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