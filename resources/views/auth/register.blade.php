<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | StyleEra Thrift</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --page: #f6f7f3;
            --pattern: #4A7FA7;
            --card: #ffffff;
            --field: #f2f6fa;
            --dark: #365f7d;
            --brand: #285943;
            --text: #405466;
            --icon: #4A7FA7;
            --danger: #a32620;
            --button-hover: #294b65;
            --field-border: #b8c8d5;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background: var(--page);
            font-family: Arial, sans-serif;
            color: var(--dark);
            line-height: 1.5;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid var(--dark);
            outline-offset: 3px;
        }

        .page {
            width: min(420px, 100%);
        }

        .back-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin: 0 0 16px;
        padding: 9px 18px;
        border: 1px solid var(--dark);
        border-radius: 40px;
        background: #ffffff;
        color: var(--dark);
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .back-button:hover {
        border-color: var(--button-hover);
        background: #e8f0f7;
        color: var(--button-hover);
        text-decoration: none;
    }
        .screen {
            padding: 36px 20px 22px;
            border-radius: 36px;
            background-color: var(--pattern);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120' fill='none' stroke='white' stroke-opacity='0.45' stroke-width='1.5'%3E%3Cpath d='M14 58C14 30 42 18 64 18C64 46 44 72 14 58Z'/%3E%3Cpath d='M14 58L54 26'/%3E%3Ccircle cx='92' cy='34' r='12'/%3E%3Cpath d='M92 22C92 16 96 12 100 12'/%3E%3Cpath d='M70 96C70 78 88 70 104 72C104 90 90 106 70 96Z'/%3E%3Cpath d='M70 96L96 76'/%3E%3Ccircle cx='28' cy='100' r='7'/%3E%3C/svg%3E");
            box-shadow: 0 12px 30px rgba(54, 95, 125, 0.18);
        }

        .card {
            padding: 32px 24px 24px;
            border-radius: 26px;
            background: var(--card);
            box-shadow: 0 10px 24px rgba(54, 95, 125, 0.16);
        }

        h1 {
            margin: 0;
            text-align: center;
            font-size: 28px;
        }

        .sub {
            margin: 4px 0 10px;
            text-align: center;
            color: var(--text);
            font-size: 14px;
        }

        label {
            display: block;
            margin: 16px 0 6px 6px;
            font-size: 14px;
            color: var(--text);
        }

        .input {
            position: relative;
        }

        .input input {
            width: 100%;
            min-width: 0;
            padding: 14px 46px;
            border: 1px solid var(--field-border);
            border-radius: 14px;
            background: var(--field);
            font: inherit;
            font-size: 15px;
            color: var(--dark);
        }

        .input input::placeholder {
            color: #65798b;
            opacity: 1;
        }

        .input input.invalid {
            border-color: var(--danger);
            box-shadow: 0 0 0 1px var(--danger);
        }

        .icon {
            position: absolute;
            left: 16px;
            top: 50%;
            width: 20px;
            height: 20px;
            transform: translateY(-50%);
            color: var(--icon);
            pointer-events: none;
        }

        .eye {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            border: 0;
            border-radius: 6px;
            background: none;
            color: var(--icon);
            cursor: pointer;
        }

        .eye:hover {
            background: #e3edf4;
        }

        .eye svg {
            width: 20px;
            height: 20px;
        }

        .eye .off {
            display: none;
        }

        .eye.on .off {
            display: block;
        }

        .eye.on .open {
            display: none;
        }

        .hint {
            margin: 6px 0 0 6px;
            font-size: 12px;
            color: var(--text);
        }

        .error {
            margin: 6px 0 0 6px;
            font-size: 13px;
            color: var(--danger);
        }

        .btn {
            width: 100%;
            margin-top: 24px;
            padding: 14px;
            border: 0;
            border-radius: 999px;
            background: var(--dark);
            color: white;
            font: inherit;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--button-hover);
        }

        .switch {
            margin: 18px 0 0;
            text-align: center;
            font-size: 13px;
            color: var(--text);
        }

        .switch a {
            color: var(--dark);
            font-weight: 700;
            text-underline-offset: 3px;
        }

        .brand {
            margin: 22px 0 0;
            text-align: center;
            font-family: Georgia, serif;
            font-size: 26px;
            font-style: italic;
            font-weight: 700;
            color: #ffffff;
        }

        .brand a {
            color: inherit;
            text-decoration: none;
        }

        .brand a:focus-visible {
            outline-color: #ffffff;
        }

        @media (max-width: 380px) {
            .screen {
                padding: 24px 14px 20px;
                border-radius: 26px;
            }

            .card {
                padding: 26px 18px 22px;
                border-radius: 20px;
            }

            h1 {
                font-size: 26px;
            }

            .brand {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <main class="page">
        <a href="{{ route('home') }}" class="back-button">
            Back 
        </a>

        <div class="screen">
            <div class="card">
                <h1>Sign up</h1>

                <p class="sub">
                    Register as a customer of StyleEra Thrift.
                </p>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf

                    @error('role')
                        <p class="error" role="alert">
                            {{ $message }}
                        </p>
                    @enderror

                    <label for="name">Name</label>

                    <div class="input">
                        <svg
                            class="icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21a8 8 0 0 1 16 0"/>
                        </svg>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Your name"
                            maxlength="255"
                            autocomplete="name"
                            class="{{ $errors->has('name') ? 'invalid' : '' }}"
                            @if ($errors->has('name'))
                                aria-invalid="true"
                                aria-describedby="name-error"
                            @endif
                            required
                        >
                    </div>

                    @error('name')
                        <p class="error" id="name-error" role="alert">
                            {{ $message }}
                        </p>
                    @enderror

                    <label for="email">Email</label>

                    <div class="input">
                        <svg
                            class="icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="M3 7l9 6 9-6"/>
                        </svg>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="example@gmail.com"
                            maxlength="255"
                            autocomplete="email"
                            class="{{ $errors->has('email') ? 'invalid' : '' }}"
                            aria-describedby="email-hint{{ $errors->has('email') ? ' email-error' : '' }}"
                            @if ($errors->has('email'))
                                aria-invalid="true"
                            @endif
                            required
                        >
                    </div>

                    <p class="hint" id="email-hint">
                        Use lowercase letters in your email address.
                    </p>

                    @error('email')
                        <p class="error" id="email-error" role="alert">
                            {{ $message }}
                        </p>
                    @enderror

                    <label for="password">Password</label>

                    <div class="input">
                        <svg
                            class="icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <rect x="5" y="11" width="14" height="10" rx="2"/>
                            <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                        </svg>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Create your password"
                            minlength="8"
                            autocomplete="new-password"
                            class="{{ $errors->has('password') ? 'invalid' : '' }}"
                            aria-describedby="password-hint{{ $errors->has('password') ? ' password-error' : '' }}"
                            @if ($errors->has('password'))
                                aria-invalid="true"
                            @endif
                            required
                        >

                        <button
                            type="button"
                            class="eye"
                            data-target="password"
                            aria-label="Show password"
                            aria-controls="password"
                            aria-pressed="false"
                        >
                            <svg
                                class="open"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            <svg
                                class="off"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>

                    <p class="hint" id="password-hint">
                        Use at least 8 characters, including letters and numbers.
                    </p>

                    @error('password')
                        <p class="error" id="password-error" role="alert">
                            {{ $message }}
                        </p>
                    @enderror

                    <label for="password_confirmation">
                        Confirm password
                    </label>

                    <div class="input">
                        <svg
                            class="icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <rect x="5" y="11" width="14" height="10" rx="2"/>
                            <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                        </svg>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Enter your password again"
                            minlength="8"
                            autocomplete="new-password"
                            class="{{ $errors->has('password_confirmation') ? 'invalid' : '' }}"
                            @if ($errors->has('password_confirmation'))
                                aria-invalid="true"
                                aria-describedby="password-confirmation-error"
                            @endif
                            required
                        >

                        <button
                            type="button"
                            class="eye"
                            data-target="password_confirmation"
                            aria-label="Show confirm password"
                            aria-controls="password_confirmation"
                            aria-pressed="false"
                        >
                            <svg
                                class="open"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            <svg
                                class="off"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>

                    @error('password_confirmation')
                        <p
                            class="error"
                            id="password-confirmation-error"
                            role="alert"
                        >
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit" class="btn">
                        Create Customer Account
                    </button>
                </form>

                <p class="switch">
                    Already have an account?
                    <a href="{{ route('login') }}">Log in here</a>
                </p>
            </div>

            <p class="brand">
                <a href="{{ route('home') }}">
                    StyleEra Thrift
                </a>
            </p>
        </div>
    </main>

    <script>
        document.querySelectorAll('.eye').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                var show = input.type === 'password';

                input.type = show ? 'text' : 'password';

                btn.classList.toggle('on', show);

                var label = btn.dataset.target === 'password_confirmation'
                    ? 'confirm password'
                    : 'password';

                btn.setAttribute(
                    'aria-label',
                    (show ? 'Hide ' : 'Show ') + label
                );

                btn.setAttribute('aria-pressed', String(show));
            });
        });
    </script>
</body>
</html>