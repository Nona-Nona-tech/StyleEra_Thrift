@extends('styleera_thrift')

@section('title', 'Customer Questions')

@section('content')
<div class="container">
    <div class="breadcrumb">
        <a href="{{ route('staff.dashboard') }}">Staff Dashboard</a>
        &gt;
        <span>Customer Questions</span>
    </div>

    <h1>Customer Questions</h1>
    <p>
        Answer questions from customers about products.
    </p>

    @if (session('success'))
        <p class="question-success">
            {{ session('success') }}
        </p>
    @endif

    @if ($questions->isEmpty())
        <p>
            No customer questions yet.
        </p>
    @else
        @foreach ($questions as $question)
            <div class="question-item">
                <p class="question-meta">
                    {{ $question->customer_name }} asked about
                    <strong>{{ $question->product_name }}</strong>
                </p>

                <p class="question-text">
                    {{ $question->question }}
                </p>

                <form
                    method="POST"
                    action="{{ route('staff.questions.update', $question->id) }}"
                >
                    @csrf
                    @method('PUT')

                    <label for="answer-{{ $question->id }}">
                        Shop reply
                    </label>

                    <textarea
                        id="answer-{{ $question->id }}"
                        name="answer"
                        rows="4"
                        required
                        maxlength="2000"
                    >{{ old('answer', $question->answer) }}</textarea>

                    <button type="submit" class="button">
                        Save Reply
                    </button>
                </form>
            </div>
        @endforeach

        <div class="question-pagination">
            {{ $questions->links() }}
        </div>
    @endif
</div>
@endsection