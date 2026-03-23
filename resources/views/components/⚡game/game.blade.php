<div>
    @if(false === $gameStarted)
        <button wire:click="startGame" class="mt-2 px-3 py-1 border rounded">
            Start game
        </button>
    @else
        @if ($banked)
            <div class="p-4 border rounded bg-green-100">
                <p class="text-lg">🏦 You banked <strong>{{ $turnScore }}</strong> points</p>
                <button wire:click="startTurn" class="mt-2 px-3 py-1 border rounded">
                    Start New Turn
                </button>
            </div>
            @return
        @endif

        <div class="mb-4">
            <strong>Current Dice:</strong><br>
            @foreach ($dice as $die)
                <span class="inline-block border px-3 py-2 mr-1 text-lg {{ $die['enabled'] ? '' : 'bg-green-500' }}">
                {{ $die['value'] }}
            </span>
            @endforeach
        </div>

        <p><strong>Turn Score:</strong> {{ $turnScore }}</p>

        @if (empty($this->possibleScores))
            <div class="mt-4 p-3 border rounded bg-red-100">
                💥 <strong>ZILCH!</strong>
                <br>
                <button wire:click="startTurn" class="mt-2 px-3 py-1 border rounded">
                    New Turn
                </button>
            </div>
        @else
            <h3 class="mt-4 font-semibold">Scoring Options</h3>

            @foreach ($this->possibleScores as $optionId => $option)
                <button
                    wire:click="keep({{ $optionId }}, {{ $option['enabled'] }})"
                    class="block mt-2 px-3 py-1 border rounded"
                >
                    Keep {{ $option['label'] }} ({{ $option['score'] }} pts)
                </button>
            @endforeach

            <div class="mt-4">
                <button wire:click="rollDice" class="px-3 py-1 border rounded">
                    🔁 Roll Again
                </button>

                <button wire:click="bank" class="ml-2 px-3 py-1 border rounded">
                    🏦 Bank
                </button>
            </div>
        @endif
            <h3 class="mt-4 font-semibold">Scores</h3>

            Player 1: {{ $scores[0] }}
            Player 2: {{ $scores[1] }}

    @endif

</div>
