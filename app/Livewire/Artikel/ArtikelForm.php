<?php

namespace App\Livewire\Artikel;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\SubKategori;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]

class ArtikelForm extends Component
{
    use WithFileUploads;

    public $artikel_id;
    public $judul;
    public $slug;
    public $deskripsi;
    public $meta_description;
    public $kategori_id;
    public $sub_kategori;
    public $bahasa = 1;
    public $gambar_artikel;
    public $caption_gambar;
    public $is_active = 1;
    public $old_image;

    public function mount($id = null)
    {
        if ($id) {
            $artikel = Artikel::findOrFail($id);
            $this->artikel_id = $artikel->id;
            $this->judul = $artikel->judul;
            $this->slug = $artikel->slug;
            $this->deskripsi = $artikel->deskripsi;
            $this->meta_description = $artikel->meta_description;
            $this->kategori_id = $artikel->kategori_id;
            $this->sub_kategori = $artikel->sub_kategori;
            $this->bahasa = $artikel->bahasa;
            $this->caption_gambar = $artikel->caption_gambar;
            $this->is_active = $artikel->is_active;
            $this->old_image = $artikel->gambar_artikel;
        }
    }

    public function render()
    {
        $kategoris = Kategori::all();
        $subKategoris = SubKategori::when($this->kategori_id, function ($query) {
            $query->where('kategori_id', $this->kategori_id);
        })->get();

        return view('livewire.artikel.artikel-form', compact('kategoris', 'subKategoris'));
    }

    public function updatedJudul($value)
    {
        $this->slug = Str::slug($value);
    }

    public function save()
    {
        $rules = [
            'judul' => 'required|string|max:255',
            'slug' => 'required|string|unique:artikels,slug,' . $this->artikel_id,
            'deskripsi' => 'required|string',
            'meta_description' => 'nullable|string',
            'kategori_id' => 'required|exists:kategoris,id',
            'sub_kategori' => 'nullable|exists:sub_kategoris,id',
            'bahasa' => 'required|integer|in:1,2',
            'caption_gambar' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
        ];

        if (!$this->artikel_id || $this->gambar_artikel) {
            $rules['gambar_artikel'] = 'required|image|max:2048';
        }

        $this->validate($rules);

        $data = [
            'judul' => $this->judul,
            'slug' => $this->slug,
            'deskripsi' => $this->deskripsi,
            'meta_description' => $this->meta_description,
            'kategori_id' => $this->kategori_id,
            'sub_kategori' => $this->sub_kategori,
            'bahasa' => $this->bahasa,
            'caption_gambar' => $this->caption_gambar,
            'is_active' => $this->is_active,
            'user_id' => auth()->id(),
        ];

        if ($this->gambar_artikel) {
            if ($this->old_image) {
                Storage::delete('public/artikel/' . $this->old_image);
            }
            
            $imageName = time() . '_' . $this->gambar_artikel->getClientOriginalName();
            $this->gambar_artikel->storeAs('public/artikel', $imageName);
            $data['gambar_artikel'] = $imageName;
        }

        if ($this->artikel_id) {
            Artikel::find($this->artikel_id)->update($data);
            $message = 'Artikel berhasil diperbarui!';
        } else {
            Artikel::create($data);
            $message = 'Artikel berhasil dibuat!';
        }

        session()->flash('success', $message);
        return redirect()->route('artikel.index');
    }

    public function removeImage()
    {
        if ($this->old_image) {
            Storage::delete('public/artikel/' . $this->old_image);
        }
        $this->gambar_artikel = null;
        $this->old_image = null;
    }
}
