<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreGameRequest;
use App\Http\Resources\GameResource;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Em vez de carregar TUDO (all), carregamos páginas de 10 jogos
        return GameResource::collection(Game::paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGameRequest $request)
    {   
        $user = $request->user();

        // Se autenticado e for admin, bloqueia criação; se não autenticado, ignora esta regra.
        if ($user && $user->type === 'A') {
            return response()->json(['message' => 'Administrators cannot play games.'], 403);
        }

        $data = $request->validated();

        $game = DB::transaction(function () use ($data) {
            $payload = $data;

            if (empty($payload['match_id']) && $this->canPersistMatch($payload)) {
                $match = GameMatch::create($this->buildMatchPayload($payload));
                $payload['match_id'] = $match->id;
            }

            return Game::create($payload);
        });
        return new GameResource($game);
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        return new GameResource($game);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreGameRequest $request, Game $game)
    {
        $payload = $request->validated();

        $game = DB::transaction(function () use ($game, $payload) {
            $game->update($payload);
            $game->refresh();

            if ($game->match_id && $this->canPersistMatch($game->toArray())) {
                $game->gameMatch()->update($this->buildMatchPayload($game->toArray()));
            }

            return $game;
        });

        return new GameResource($game);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
        //
    }

    private function canPersistMatch(array $payload): bool
    {
        return !empty($payload['player1_user_id']) && !empty($payload['player2_user_id']);
    }

    private function buildMatchPayload(array $payload): array
    {
        $custom = $payload['custom'] ?? [];
        if (!is_array($custom)) {
            $custom = json_decode(json_encode($custom), true) ?? [];
        }

        $matchScore = $custom['matchScore'] ?? [];
        if (!is_array($matchScore)) {
            $matchScore = [];
        }

        return [
            'type' => $payload['type'] ?? '3',
            'status' => $payload['status'] ?? 'Ended',
            'player1_user_id' => $payload['player1_user_id'],
            'player2_user_id' => $payload['player2_user_id'],
            'winner_user_id' => $payload['winner_user_id'] ?? null,
            'loser_user_id' => $payload['loser_user_id'] ?? null,
            'stake' => (int) ($custom['betAmount'] ?? 0),
            'player1_marks' => $matchScore['player'] ?? null,
            'player2_marks' => $matchScore['opponent'] ?? null,
            'player1_points' => $payload['player1_points'] ?? null,
            'player2_points' => $payload['player2_points'] ?? null,
            'began_at' => $payload['began_at'] ?? null,
            'ended_at' => $payload['ended_at'] ?? null,
            'total_time' => $payload['total_time'] ?? null,
            'custom' => $custom ?: null,
        ];
    }
}
