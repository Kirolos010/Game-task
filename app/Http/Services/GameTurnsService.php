<?php

namespace App\Http\Services;

class GameTurnsService
{
    /**
     * Generate game turns based on rotation pattern
     *
     * @param int $numPlayers
     * @param int $numTurns
     * @param string $startPlayer
     * @return array
     */
    public function generateGameTurns(int $numPlayers, int $numTurns, string $startPlayer): array
    {
        $turns = [];
        $players = $this->getPlayersList($numPlayers);

        $startOffset = ord($startPlayer) - ord('A');

        $cycleLength = $numPlayers * 2;

        for ($turn = 0; $turn < $numTurns; $turn++) {
            $positionInCycle = ($turn + $startOffset) % $cycleLength;

            if ($positionInCycle < $numPlayers) {
                $turns[] = $this->rotateArray($players, $positionInCycle);
            } else {
                $reversePosition = $positionInCycle - $numPlayers;
                $rotated = $this->rotateArray($players, $numPlayers - 1);
                $turns[] = $this->rotateArray(array_reverse($rotated), $reversePosition);
            }
        }

        return $turns;
    }

    /**
     * Get list of players from A to the specified count
     *
     * @param int $count
     * @return array
     */
    private function getPlayersList(int $count): array
    {
        $players = [];
        for ($i = 0; $i < $count; $i++) {
            $players[] = chr(ord('A') + $i);
        }
        return $players;
    }

    /**
     * Rotate array left by n positions
     *
     * @param array $array
     * @param int $positions
     * @return array
     */
    private function rotateArray(array $array, int $positions): array
    {
        $positions = $positions % count($array);
        return array_merge(
            array_slice($array, $positions),
            array_slice($array, 0, $positions)
        );
    }

    /**
     * Get the starting player for a specific turn
     *
     * @param int $numPlayers
     * @param int $turnNumber (0-indexed)
     * @param string $initialStartPlayer
     * @return string
     */
    public function getStartingPlayerForTurn(int $numPlayers, int $turnNumber, string $initialStartPlayer): string
    {
        $players = $this->getPlayersList($numPlayers);
        $startOffset = ord($initialStartPlayer) - ord('A');
        $cycleLength = $numPlayers * 2;
        $positionInCycle = ($turnNumber + $startOffset) % $cycleLength;

        if ($positionInCycle < $numPlayers) {
            $rotated = $this->rotateArray($players, $positionInCycle);
            return $rotated[0];
        } else {
            $reversePosition = $positionInCycle - $numPlayers;
            $rotated = $this->rotateArray($players, $numPlayers - 1);
            $reversed = $this->rotateArray(array_reverse($rotated), $reversePosition);
            return $reversed[0];
        }
    }
}
