<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Candidat;

class CheckParti extends Component
{

    public $parti;
    public $partiExists = false;

    public function updateParti($value)
    {
        $this->partiExists = Candidat::where('parti', $value)->exists();
    }

    public function render()
    {
        return view('livewire.check-parti');
    }
}
