<?php

use Livewire\Volt\Component;

new class extends Component {
    public $toggleSwitch = false;
   
    //
}; ?>

<div x-data="{
    localToggle: @entangle('toggleSwith'),
}">
<label for="toggleSwitch">
<div>
    <input type="checkbox" id="toggelSwitch"    x-model="localToggle"
     x-on:change="$wire.flipSwitch()">
    <div> </div>
    <div x-bind >
</div>
</label>    
</div>
