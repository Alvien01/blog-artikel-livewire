<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            {{ $artikel_id ? 'Edit Artikel' : 'Tambah Artikel Baru' }}
        </h1>
        <p class="text-gray-600">Isi form di bawah untuk {{ $artikel_id ? 'mengedit' : 'menambah' }} artikel</p>
    </div>

    @if (session()->has('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-6 bg-white p-6 rounded-lg shadow">
        <!-- Basic Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Artikel *</label>
                    <input type="text" wire:model="judul" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('judul') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Slug *</label>
                    <input type="text" wire:model="slug" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('slug') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                        <select wire:model="kategori_id" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sub Kategori</label>
                        <select wire:model="sub_kategori" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                {{ !$kategori_id ? 'disabled' : '' }}>
                            <option value="">Pilih Sub Kategori</option>
                            @foreach($subKategoris as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->sub_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bahasa *</label>
                        <select wire:model="bahasa" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="1">Indonesia</option>
                            <option value="2">English</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                        <select wire:model="is_active" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
                    <textarea wire:model="meta_description" rows="3" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Deskripsi singkat untuk SEO..."></textarea>
                </div>
            </div>

            <!-- Image Upload -->
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Artikel {{ !$artikel_id ? '*' : '' }}</label>
                    
                    @if ($gambar_artikel)
                        <div class="mb-4">
                            <img src="{{ $gambar_artikel->temporaryUrl() }}" 
                                 class="w-full h-48 object-cover rounded-lg">
                        </div>
                    @elseif($old_image)
                        <div class="mb-4">
                            <img src="{{ asset('storage/artikel/' . $old_image) }}" 
                                 class="w-full h-48 object-cover rounded-lg">
                        </div>
                    @endif

                    <div class="flex items-center space-x-4">
                        <input type="file" wire:model="gambar_artikel" 
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        
                        @if ($gambar_artikel || $old_image)
                            <button type="button" wire:click="removeImage" 
                                    class="px-4 py-2 text-red-600 hover:text-red-800">
                                Hapus
                            </button>
                        @endif
                    </div>
                    @error('gambar_artikel') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Caption Gambar</label>
                    <input type="text" wire:model="caption_gambar" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Kredit foto atau deskripsi gambar...">
                </div>
            </div>
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Lengkap *</label>
            <textarea wire:model="deskripsi" rows="10" 
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
            @error('deskripsi') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('artikel.index') }}" 
               class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500">
                {{ $artikel_id ? 'Update Artikel' : 'Simpan Artikel' }}
            </button>
        </div>
    </form>
</div>