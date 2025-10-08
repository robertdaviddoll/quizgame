<x-layouts.app :title="__('Quiz')">
    <p class="text-xl">QUIZ CODE: {{ $game->code }}</p>
    <hr class="mb-4">
    <livewire:player-list :id="$game->id" />
    <form action="{{ route('quiz.start') }}" method="get">
        <input type="hidden" name="game_code" value="{{ $game_code }}">
        <livewire:ready-button :game_id="$game->id" :user_id="$user_id" />
        <livewire:start-button :game_id="$game->id" :user_id="$user_id" />
    </form>

</x-layouts.app>
