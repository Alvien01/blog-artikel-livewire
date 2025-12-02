<?php

namespace App\Livewire\Artikel;

use Livewire\Component;
use App\Models\Artikel;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]

class ArtikelIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $perPage = 10;

    public function render()
    {
        $artikels = Artikel::with(['kategori', 'subKategori', 'user'])
            ->when($this->search, function ($query) {
                $query->where('judul', 'like', '%' . $this->search . '%')
                      ->orWhere('deskripsi', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.artikel.artikel-index', [
            'artikels' => $artikels
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $artikel = Artikel::find($id);
        
        // Delete image if exists
        if ($artikel->gambar_artikel) {
            \Illuminate\Support\Facades\Storage::delete('public/artikel/' . $artikel->gambar_artikel);
        }
        
        $artikel->delete();
        
        session()->flash('success', 'Artikel berhasil dihapus!');
    }

    public function toggleStatus($id)
    {
        $artikel = Artikel::find($id);
        $artikel->update(['is_active' => !$artikel->is_active]);
        
        $status = $artikel->is_active ? 'diaktifkan' : 'dinonaktifkan';
        session()->flash('success', "Artikel berhasil {$status}!");
    }
}
