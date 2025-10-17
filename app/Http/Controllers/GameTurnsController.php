<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\GameTurnsRequest;
use App\Http\Services\GameTurnsService;
use Illuminate\Http\JsonResponse;

class GameTurnsController extends Controller
{
    protected GameTurnsService $gameTurnsService;

    public function __construct(GameTurnsService $gameTurnsService)
    {
        $this->gameTurnsService = $gameTurnsService;
    }

    /**
     * Get game turns with player rotation
     *
     * @param GameTurnsRequest $request
     * @return JsonResponse
     */
    public function getTurns(GameTurnsRequest $request): JsonResponse
    {

        $numPlayers = $request->input('players', 3);
        $numTurns = $request->input('turns', 3);
        $startPlayer = $request->input('start_player', 'A');

        $turns = $this->gameTurnsService->generateGameTurns(
            $numPlayers,
            $numTurns,
            $startPlayer
        );

        return response()->json(
        ['message'=>'Turns Retrive Success'
        ,'turns'=>$turns]);
    }
}
