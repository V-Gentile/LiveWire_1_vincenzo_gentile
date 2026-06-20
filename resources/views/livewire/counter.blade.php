<div>
    <h2>{{$value}}</h2>

    <button class="btn btn-danger" wire:click="incrementByNumber(5)">+ 5
    </button>

    <button class="btn btn-danger" wire:click="increment">+ 1
    </button>

    <button class="btn btn-success" wire:click="decrement">- 1
    </button>

    <button class="btn btn-success" wire:click="decrementByNumber(5)">- 5
    </button>

</div>
