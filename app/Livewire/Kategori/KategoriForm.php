<?php

namespace App\Livewire\Kategori;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]


class KategoriForm extends Component
{
    public function render()
    {
        return view('livewire.kategori.kategori-form');
    }
}
