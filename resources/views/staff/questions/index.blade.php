<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Questions | StyleEra Thrift</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            background: #f6f7f3;
            color: #24352b;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        .container {
            max-width: 1000px;
            margin: 20px auto;
        }

        .navigation {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .navigation form {
            margin: 0;
        }

        .button {
            display: inline-block;
            padding: 9px 16px;
            border: 1px solid #365f7d;
            border-radius: 9px;
            background: #365f7d;
            color: white;
            font: inherit;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .button:hover {
            background: #294b65;
        }

        .button:focus-visible {
            outline: 3px solid #4a7fa7;
            outline-offset: 3px;
        }

        .logout {
            background: white;
            border-color: #b42318;
            color: #b42318;
        }

        .logout:hover {
            background: #fef3f2;
        }

        .page-heading {
            margin-top: 24px;
            padding: 24px;
            border: 1px solid #dce4eb;
            border-top: 4px solid #4a7fa7;
            border-radius: 14px;
            background: white;
        }

        h1 {
            margin: 0 0 8px;
            color: #365f7d;
        }

        .page-heading p {
            margin: 6px 0;
        }

        .question-success {
            padding: 14px;
            border-radius: 9px;
            background: #e4edde;
            color: #285943;
        }

        .question-item {
            margin-top: 20px;
            padding: 24px;
            border: 1px solid #dce4eb;
            border-radius: 14px;
            background: white;
        }

        .question-meta {
            margin: 0 0 10px;
            color: #596653;
            font-size: 14px;
        }

        .question-text {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .question-form {
            margin-top: 18px;
        }

        .question-form label {
            display: block;
            font-weight: 700;
        }

        .question-form textarea {
            display: block;
            width: 100%;
            margin: 12px 0;
            padding: 12px;
            border: 1px solid #9aa793;
            border-radius: 9px;
            font: inherit;
            resize: vertical;
        }

        .question-form button {
            border: 0;
            font: inherit;
            cursor: pointer;
        }

        .shop-answer {
            margin-top: 14px;
            padding: 14px;
            border-left: 4px solid #285943;
            border-radius: 7px;
            background: #f6f7f3;
        }

        .answer-label {
            margin-top: 0;
            font-weight: 700;
        }

        .question-help {
            color: #596653;
            font-size: 14px;
        }

        .question-error {
            color: #b91c1c;
        }

        .question-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
            margin-top: 24px;
        }

        .question-pagination a {
            color: #365f7d;
        }

        @media (max-width: 600px) {
            body {
                padding: 16px;
            }

            .question-item {
                padding: 18px;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <nav class="navigation" aria-label="Account navigation">
            <a href="{{ route('staff.dashboard') }}" class="button">
                Staff Dashboard
            </a>

            <a href="{{ route('home') }}" class="button">
                Browse Store
            </a>

            <a href="{{ route('profile.edit') }}" class="button">
                My Profile
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="button logout">
                    Logout
                </button>
            </form>
        </nav>

        <section class="page-heading">
            <h1>Customer Questions</h1>

            <p>
                Read customer questions and write public shop replies.
            </p>
        </section>

        @if (session('success'))
            <p class="question-success" role="status">
                {{ session('success') }}
            </p>
        @endif

        @if ($questions->isEmpty())
            <section class="question-item">
                <p>
                    No customer questions yet.
                </p>
            </section>
        @else
            @foreach ($questions as $question)
                <section class="question-item">
                    <p class="question-meta">
                        {{ $question->customer_name }} asked about
                        <strong>{{ $question->product_name }}</strong>
                    </p>

                    <p class="question-text">
                        {{ $question->question }}
                    </p>

                    @if ($question->answer !== null)
                        <div class="shop-answer">
                            <p class="answer-label">
                                Reply from StyleEra Thrift
                            </p>

                            <p class="question-text">
                                {{ $question->answer }}
                            </p>
                        </div>
                    @else
                        <p class="question-help">
                            Waiting for a reply.
                        </p>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('staff.questions.update', $question->id) }}"
                        class="question-form"
                    >
                        @csrf
                        @method('PUT')

                        <label for="answer-{{ $question->id }}">
                            {{ $question->answer === null ? 'Write a public shop reply' : 'Edit your public shop reply' }}
                        </label>

                        <textarea
                            id="answer-{{ $question->id }}"
                            name="answer"
                            rows="4"
                            maxlength="2000"
                            required
                        >{{ old('answer', $question->answer) }}</textarea>

                        <button type="submit" class="button">
                            {{ $question->answer === null ? 'Save Reply' : 'Update Reply' }}
                        </button>
                    </form>
                </section>
            @endforeach

            <div class="question-pagination">
                {{ $questions->links() }}
            </div>
        @endif
    </main>
</body>
</html>