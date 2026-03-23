<?php

use Livewire\Component;

new class extends Component
{
    public bool $gameStarted = false;
    public array $dice = [];
    public array $possibleScores = [];

    public array $pinned = [];
    public int $turnScore = 0;
    public bool $banked = false;

    public int $maxDice = 6;

    public array $scores = [
        0,
        0
    ];

    public bool $turn = false;

    public function mount(): void
    {
        $this->resetDice();
    }

    public function resetDice(): void
    {
        $this->reset(['dice', 'possibleScores']);
        for($i = 0; $i < $this->maxDice; $i++) {
            $this->dice[] = [
                'value' => random_int(1, 6),
                'enabled' => true,
            ];
        }
    }

    public function startGame(): void
    {
        $this->gameStarted = true;
        $this->startTurn();
    }

    public function startTurn()
    {
        $this->reset(['pinned', 'turnScore', 'banked']);
        $this->resetDice();
        $this->rollDice();
    }

    public function rollDice(): void
    {
        if(empty($this->getRoll())) {
            $this->resetDice();
        }
        foreach($this->dice as $index => $die) {
           if ($die['enabled']) {
               $this->dice[$index]['value'] = random_int(1, 6);
           }
       }


        $this->possibleScores = $this->getScoringOptions();
    }

    public function keep(int $optionIndex, bool $enabled = false): void
    {
        foreach ($this->possibleScores[$optionIndex]['dice'] as $die) {
            $roll = $this->getRoll($enabled);
            $index = array_search($die, $roll);

            $this->dice[$index]['enabled'] = !$enabled;
        }

        if($enabled) {
            $this->turnScore += $this->possibleScores[$optionIndex]['score'];
        } else {
            $this->turnScore -= $this->possibleScores[$optionIndex]['score'];
        }

        $this->possibleScores[$optionIndex]['enabled'] = !$enabled;
    }

    public function bank()
    {
        $this->scores[$this->turn] += $this->turnScore;
        $this->turn = !$this->turn;
        $this->banked = true;
    }

    public function getRoll(bool $enabled = true): array
    {
        $roll = [];
        foreach ($this->dice as $index => $die) {
            if($die['enabled'] === $enabled) {
                $roll[$index] = $die['value'];
            }
        }

        return $roll;
    }

    public function getScoringOptions(): array {
        $roll = $this->getRoll();

        $counts = array_count_values($roll);
        ksort($counts);
        sort($roll);

        $options = [];

        if ($roll === [1,2,3,4,5,6]) {
            $options[] = [
                'label' => 'Straight (1–6)',
                'dice'  => $roll,
                'score' => 2000,
                'enabled' => true,
            ];
            return $options;
        }

        $pairs = count(array_filter($counts, fn($c) => $c === 2));
        if (count($roll) === 6 && $pairs === 3) {
            $options[] = [
                'label' => 'Three pairs',
                'dice'  => $roll,
                'score' => 500,
                'enabled' => true,
            ];
            return $options;
        }

        $triples = count(array_filter($counts, fn($c) => $c === 3));
        if (count($roll) === 6 && $triples === 2) {
            $options[] = [
                'label' => 'Two triples',
                'dice'  => $roll,
                'score' => 1000,
                'enabled' => true,
            ];
            return $options;
        }

        foreach ($counts as $face => $count) {
            if ($count >= 3) {
                $base = ($face == 1) ? 1000 : $face * 100;
                $score = $base * pow(2, $count - 3);

                $options[] = [
                    'label' => "$count × $face",
                    'dice'  => array_fill(0, $count, $face),
                    'score' => $score,
                    'enabled' => true,
                ];
            }
        }

        if (isset($counts[1])) {
            $options[] = [
                'label' => 'Single one',
                'dice'  => [1],
                'score' => 100,
                'enabled' => true,
            ];
        }

        if (isset($counts[5])) {
            $options[] = [
                'label' => 'Single five',
                'dice'  => [5],
                'score' => 50,
                'enabled' => true,
            ];
        }

        return $options;
    }
};
