<?php

namespace App\Livewire\Kategori;

use Livewire\Component;
use App\Models\Kategori;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]

class KategoriIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $perPage = 10;
    public $showForm = false;
    public $formData = [
        'id' => null,
        'nama_kategori' => '',
        'slug' => ''
    ];

    public function render()
    {
        $kategoris = Kategori::when($this->search, function ($query) {
            $query->where('nama_kategori', 'like', '%' . $this->search . '%');
        })
        ->withCount('artikels')
        ->latest()
        ->paginate($this->perPage);

        return view('livewire.kategori.kategori-index', [
            'kategoris' => $kategoris
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->reset('formData');
        $this->showForm = true;
    }

    public function edit($id)
    {
        $kategori = Kategori::find($id);
        $this->formData = [
            'id' => $kategori->id,
            'nama_kategori' => $kategori->nama_kategori,
            'slug' => $kategori->slug
        ];
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'formData.nama_kategori' => 'required|string|max:255',
            'formData.slug' => 'required|string|unique:kategoris,slug,' . $this->formData['id']
        ]);

        if ($this->formData['id']) {
            Kategori::find($this->formData['id'])->update($this->formData);
            $message = 'Kategori berhasil diperbarui!';
        } else {
            Kategori::create($this->formData);
            $message = 'Kategori berhasil dibuat!';
        }

        $this->showForm = false;
        $this->reset('formData');
        session()->flash('success', $message);
    }

    public function delete($id)
    {
        $kategori = Kategori::find($id);
        
        // Check if kategori has articles
        if ($kategori->artikels()->count() > 0) {
            session()->flash('error', 'Tidak dapat menghapus kategori yang masih memiliki artikel!');
            return;
        }
        
        $kategori->delete();
        session()->flash('success', 'Kategori berhasil dihapus!');
    }
}
