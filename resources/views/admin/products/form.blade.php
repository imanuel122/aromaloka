@extends('layouts.admin')

@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
    @php
        $editing = $product->exists;
        $useOld = old('_form') === 'product'; // isian lama hanya untuk formulir produk ini
        $v = fn(string $field, $default = '') => $useOld ? old($field, '') : $default;
        $active = $useOld ? (bool) old('is_active') : $product->is_active;

        $card = 'rounded-xl border border-gray-200 bg-white p-5';
        $input =
            'mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm transition placeholder:text-gray-400 focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark';
        $border = fn(string $field) => $errors->has($field) ? 'border-red-400' : 'border-gray-300';
        $label = 'text-sm font-semibold';
    @endphp

    <div class="mx-auto max-w-4xl space-y-4">
        <a href="{{ route('admin.products.index') }}"
            class="inline-flex items-center gap-1 text-sm font-medium text-brand-dark hover:underline">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M15 6l-6 6 6 6" />
            </svg>
            Kembali ke daftar produk
        </a>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-bold sm:text-2xl">{{ $editing ? $product->name : 'Produk Baru' }}</h2>

            @if ($editing && $product->is_active && $product->variants->where('is_active', true)->isNotEmpty())
                <a href="{{ url('/produk/' . $product->slug) }}" target="_blank" rel="noopener"
                    class="text-sm font-semibold text-brand-dark hover:underline">Lihat di toko ↗</a>
            @endif
        </div>

        @if ($editing && $product->variants->where('is_active', true)->isEmpty())
            <div class="rounded-lg border border-accent/40 bg-accent/15 px-4 py-3 text-sm">
                Produk ini belum punya varian aktif, jadi belum tampil di toko. Tambahkan varian di bagian bawah.
            </div>
        @endif

        {{-- Data produk --}}
        <form method="POST" enctype="multipart/form-data"
            action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}"
            x-data="{ submitting: false }" @submit="submitting = true" class="{{ $card }} space-y-6">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif
            <input type="hidden" name="_form" value="product">

            <h3 class="text-base font-bold">Data Produk</h3>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="{{ $label }}">Nama produk</label>
                    <input id="name" type="text" name="name" maxlength="100"
                        value="{{ $v('name', $product->name) }}" class="{{ $input }} {{ $border('name') }}">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="aroma_family" class="{{ $label }}">Kategori aroma</label>
                    <select id="aroma_family" name="aroma_family"
                        class="{{ $input }} bg-white {{ $border('aroma_family') }}">
                        <option value="">Pilih kategori</option>
                        @foreach ($aromas as $key => $name)
                            <option value="{{ $key }}" @selected($v('aroma_family', $product->aroma_family) === $key)>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('aroma_family')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-end">
                    <label class="flex items-center gap-2 pb-2.5 text-sm font-medium">
                        <input type="checkbox" name="is_active" value="1" @checked($active)
                            class="h-4 w-4 rounded border-gray-300 accent-brand-dark">
                        Produk aktif (tampil di toko)
                    </label>
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="{{ $label }}">Deskripsi singkat</label>
                    <textarea id="description" name="description" rows="3" maxlength="500"
                        class="{{ $input }} {{ $border('description') }}">{{ $v('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Catatan aroma --}}
            <div>
                <p class="{{ $label }}">Catatan aroma <span class="font-normal text-muted">(pisahkan dengan
                        koma)</span></p>
                <div class="mt-1.5 grid gap-4 sm:grid-cols-3">
                    @foreach (['top_notes' => 'Top note', 'middle_notes' => 'Middle note', 'base_notes' => 'Base note'] as $field => $title)
                        <div>
                            <label for="{{ $field }}"
                                class="text-xs font-semibold text-muted">{{ $title }}</label>
                            <input id="{{ $field }}" type="text" name="{{ $field }}" maxlength="150"
                                value="{{ $v($field, $product->{$field}) }}" placeholder="Contoh: Bergamot, pir"
                                class="{{ $input }} {{ $border($field) }}">
                            @error($field)
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
                <p class="mt-1.5 text-xs text-muted">Bahan yang namanya ada di kamus aroma otomatis dijelaskan di halaman
                    produk.</p>
            </div>

            {{-- Gambar --}}
            <div x-data="{ preview: @js($product->image_url), removing: false }">
                <p class="{{ $label }}">Gambar produk</p>

                <div class="mt-2 flex flex-wrap items-start gap-4">
                    <div
                        class="flex h-32 w-32 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-gray-100 ring-1 ring-gray-200">
                        <img x-show="preview && !removing" x-cloak :src="preview" alt="Pratinjau gambar"
                            class="h-full w-full object-cover">
                        <svg x-show="!preview || removing" class="h-10 w-10 text-gray-300" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z" />
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1 space-y-2">
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                            @change="const f = $event.target.files[0]; if (f) { preview = URL.createObjectURL(f); removing = false }"
                            class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-dark hover:file:bg-brand/20">
                        <p class="text-xs text-muted">JPG, PNG, atau WebP, maksimal 2 MB. Rasio landscape (16:9) paling pas
                            di kartu produk.</p>
                        @error('image')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        @if ($product->image)
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="remove_image" value="1" x-model="removing"
                                    class="h-4 w-4 rounded border-gray-300 accent-red-600">
                                Hapus gambar saat ini
                            </label>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-100 pt-5">
                <a href="{{ route('admin.products.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold transition hover:bg-gray-50 active:scale-95">Batal</a>
                <button type="submit" :disabled="submitting"
                    class="rounded-lg bg-brand-dark px-6 py-2.5 text-sm font-semibold text-white transition active:scale-95 disabled:cursor-not-allowed disabled:opacity-60">
                    <span
                        x-text="submitting ? 'Menyimpan…' : '{{ $editing ? 'Simpan Perubahan' : 'Buat Produk' }}'"></span>
                </button>
            </div>
        </form>

        {{-- Varian (hanya saat mengubah produk) --}}
        @if ($editing)
            <div class="space-y-3">
                <div>
                    <h3 class="text-base font-bold">Varian</h3>
                    <p class="text-sm text-muted">Tiap ukuran punya harga, stok, dan berat sendiri. Berat dipakai untuk
                        menghitung ongkos kirim.</p>
                </div>

                @foreach ($product->variants as $variant)
                    @include('admin.products._variant', [
                        'product' => $product,
                        'variant' => $variant,
                        'orderedIds' => $orderedIds,
                    ])
                @endforeach

                @include('admin.products._variant', [
                    'product' => $product,
                    'variant' => null,
                    'orderedIds' => $orderedIds,
                ])
            </div>

            {{-- Hapus produk --}}
            <div class="{{ $card }} border-red-200">
                <h3 class="text-base font-bold text-red-700">Hapus Produk</h3>
                <p class="mt-1 text-sm text-muted">
                    Produk yang sudah pernah dipesan tidak bisa dihapus. Untuk menyembunyikannya dari toko, hilangkan
                    centang "Produk aktif".
                </p>

                <div class="mt-3 sm:w-48">
                    <x-confirm-modal variant="danger" label="Hapus Produk" :action="route('admin.products.destroy', $product)" title="Hapus produk ini?"
                        message="Produk, semua variannya, dan gambarnya akan dihapus permanen." confirm="Ya, hapus produk"
                        cancel="Batal" />
                </div>
            </div>
        @endif
    </div>
@endsection
