<?php

namespace App\Livewire\SubKategori;

use Livewire\Component;
use App\Models\SubKategori;
use App\Models\Kategori;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]

class SubKategoriIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $perPage = 10;
    public $showForm = false;
    public $formData = [
        'id' => null,
        'sub_kategori' => '',
        'slug' => '',
        'kategori_id' => ''
    ];

    public function render()
    {
        $subKategoris = SubKategori::with('kategori')
            ->when($this->search, function ($query) {
                $query->where('sub_kategori', 'like', '%' . $this->search . '%');
            })
            ->withCount('artikels')
            ->latest()
            ->paginate($this->perPage);

        $kategoris = Kategori::all();

        return view('livewire.sub-kategori.sub-kategori-index', [
            'subKategoris' => $subKategoris,
            'kategoris' => $kategoris
        ]);
    }

    public function create()
    {
        $this->reset('formData');
        $this->showForm = true;
    }

    public function edit($id)
    {
        $subKategori = SubKategori::find($id);
        $this->formData = [
            'id' => $subKategori->id,
            'sub_kategori' => $subKategori->sub_kategori,
            'slug' => $subKategori->slug,
            'kategori_id' => $subKategori->kategori_id
        ];
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'formData.sub_kategori' => 'required|string|max:255',
            'formData.slug' => 'required|string|unique:sub_kategoris,slug,' . $this->formData['id'],
            'formData.kategori_id' => 'required|exists:kategoris,id'
        ]);

        if ($this->formData['id']) {
            SubKategori::find($this->formData['id'])->update($this->formData);
            $message = 'Sub Kategori berhasil diperbarui!';
        } else {
            SubKategori::create($this->formData);
            $message = 'Sub Kategori berhasil dibuat!';
        }

        $this->showForm = false;
        $this->reset('formData');
        session()->flash('success', $message);
    }

    public function delete($id)
    {
        $subKategori = SubKategori::find($id);
        
        // Check if sub kategori has articles
        if ($subKategori->artikels()->count() > 0) {
            session()->flash('error', 'Tidak dapat menghapus sub kategori yang masih memiliki artikel!');
            return;
        }
        
        $subKategori->delete();
        session()->flash('success', 'Sub Kategori berhasil dihapus!');
    }
}
