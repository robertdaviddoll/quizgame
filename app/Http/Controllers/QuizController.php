<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\Game;
use App\Models\GameUser;
use App\Models\GameQuestion;
use App\Models\GameAnswer;
use App\Models\QuestionCategory;
use App\Models\Question;
use App\Models\QuestionAnswer;
use App\Services\GameService;
use App\Action\Game\CreateGame;
use App\Action\Game\JoinGame;
use App\Action\Game\LobbyGame;
use App\Action\Game\StartGame;
use App\Action\Game\NextQuestion;
use App\Action\Game\ScoreGame;

class QuizController extends Controller
{

    public function index (Request $request) {
        return view('quiz.index');
    }

    public function new (Request $request) {
        $user_id = Auth::user()->id;

        $createGame = new CreateGame();
        $createGame->setUserId($user_id);
        $createGame->generateNewGameCode();
        $createGame->create();

        $game_code = $createGame->getGameCode();
        
        $joinGame = new JoinGame();
        $joinGame->setUserId($user_id);
        $joinGame->setGameCode($game_code);
        $joinGame->join();

        return redirect()->route('quiz.lobby', ['code' => $createGame->getGameCode()]);
    }

    public function join (Request $request) {
        return view('quiz.join', []);
    }

    public function joinByCode (Request $request) {
        $user_id = Auth::User()->id;
        $game_code = $request->query('code');
        
        $joinGame = new JoinGame();
        $joinGame->setUserId($user_id);
        $joinGame->setGameCode($game_code);
        $joinGame->join();

        $game = $joinGame->getGame();

        return redirect()->route('quiz.lobby', ['code' => $game->code]);
    }

    public function lobby (Request $request, $code) {
        $user_id = Auth::User()->id;
        $game_code = $code;

        $lobbyGame = (new LobbyGame());
        $lobbyGame->setUserId($user_id);
        $lobbyGame->setGameCode($game_code);
        
        $game = $lobbyGame->getGame();

        return view('quiz.lobby', [
            'user_id' => $user_id, 
            'game_code' => $game_code, 
            'game' => $game, 
        ]);
    }

    public function start (Request $request) {
        $user_id = Auth::User()->id;
        $game_code = $request->game_code;

        $startGame = (new StartGame());
        $startGame->setUserId($user_id);
        $startGame->setGameCode($game_code);
        $startGame->start();

        $nextQuestion = (new NextQuestion());
        $nextQuestion->setUserId($user_id);
        $nextQuestion->setGameCode($game_code);
        $question = $nextQuestion->getNextQuestion();

        return redirect()->route('quiz.question', [
            'game_code' => $game_code, 
            'question_id' => $question->id
        ]);
    }

    public function question (Request $request) {
        $user_id = Auth::User()->id;
        $game_code = $request->game_code;

        $nextQuestion = (new NextQuestion());
        $nextQuestion->setUserId($user_id);
        $nextQuestion->setGameCode($game_code);
        $question = $nextQuestion->getNextQuestion();

        if (is_null($question)) {
            return redirect()->route('quiz.score', [
                'game_code' => $game_code, 
            ]);
        }
        
        return view('quiz.question', ['game_code' => $game_code, 'question' => $question]);
    }

    public function answer (Request $request) {
        $game_code = $request->game_code;
        $game = Game::where('code', $request->game_code)->firstOrFail();
        $user = Auth::user();
        $question = Question::find($request->question_id);
        $questionAnswer = QuestionAnswer::find($request->answer);

        $gameQuestion = GameQuestion::where('game_id', $game->id)
            ->where('question_id', $question->id)
            ->first();
        $gameQuestion->update(['answer_count' => $gameQuestion->answer_count+1]);
        $gameQuestion->save();

        GameAnswer::create([
            'game_id' => $game->id, 
            'user_id' => $user->id, 
            'question_id' => $question->id, 
            'answer_id' => $questionAnswer->id, 
            'correct' => $questionAnswer->correct, 
        ]);

        return view('quiz.answer', [
            'game_code' => $game_code, 
            'question' => $question, 
            'selected_answer' => $questionAnswer, 
            'isCorrect' => $questionAnswer->correct, 
        ]);
    }

    public function score (Request $request) {
        $game_code = $request->game_code;
        $user_id = Auth::User()->id;

        $scoreGame = (new ScoreGame());
        $scoreGame->setUserId($user_id);
        $scoreGame->setGameCode($game_code);

        return view('quiz.score', [
            'game_code' => $game_code, 
            'user_id' => $user_id, 
            'correct_answers' => $scoreGame->getCorrectAnswers(), 
            'total_answers' => $scoreGame->getTotalAnswers(), 
        ]);
    }
}
