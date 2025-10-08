<x-layouts.app :title="__('Final Score - Quiz')">
    <p class="text-xl">QUIZ CODE: {{ $game_code }}</p>
    <hr class="mb-4">

    <h3>{{ $correct_answers }} / {{ $total_answers }} correct!</h3>
</x-layouts.app>
