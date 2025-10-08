<x-layouts.app :title="__('Quiz Question')">
    <p class="text-xl">Quiz Question</p>
    <span> # {{ $game_code }}</span>
    <hr class="mb-4">
    {{ $question->question }}
    <form action="{{ route('quiz.answer') }}" method="post">
        @csrf
        
        <input type="hidden" name="game_code" value="{{ $game_code }}">
        <input type="hidden" name="question_id" id="question_id" value="{{ $question->id }}">  <br>
        @foreach($question->answers as $answer)
            <input type="radio" name="answer" value="{{ $answer->id }}" id="answer_{{ $answer->id }}"> 
            <label for="answer_{{ $answer->id }}">
                {{ $answer->answer }}
            </label> 
            <br>
        @endforeach
        <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Submit</button>
    </form>
</x-layouts.app>
