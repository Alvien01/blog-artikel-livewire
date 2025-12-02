<?php

namespace App\Livewire\SubKategori;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]


class SubKategoriForm extends Component
{
    public function render()
    {
        return view('livewire.sub-kategori.sub-kategori-form');
    }
}
