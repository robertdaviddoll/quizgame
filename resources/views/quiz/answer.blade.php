<x-layouts.app :title="__('Quiz Question')">
    <p class="text-xl">Quiz Question</p>
    <hr class="mb-4">
    {{ $question->question }}
    <br><br>
    @if ($isCorrect)
        Correct!
    @else
        Incorrect!
    @endif
    <br><br>
    
    @foreach($question->answers as $answer)
        @if ($answer->id == $selected_answer->id)
            [
        @endif
        {{ $answer->answer }}
        @if ($answer->id == $selected_answer->id)
            ]
        @endif
        <br>
    @endforeach
    <form action="{{ route('quiz.question') }}" method="get">
        <input type="hidden" name="game_code" value="{{ $game_code }}">
        <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Next</button>
    </form>
</x-layouts.app>
