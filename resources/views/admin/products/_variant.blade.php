@php
    $isNew = $variant === null;
    $key = $isNew ? 'variant_new' : 'variant_' . $variant->id;
    $useOld = old('_form') === $key; // pakai isian lama hanya untuk formulir yang gagal divalidasi
    $bag = $errors->getBag($key);
    $locked = !$isNew && in_array($variant->id, $orderedIds, true);

    $value = fn(string $field, $default) => $useOld ? old($field) : $default;
    $active = $useOld ? (bool) old('is_active') : ($isNew ? true : $variant->is_active);

    $input =
        'mt-1 w-full rounded-lg border px-3 py-2 text-sm transition focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark';
    $border = fn(string $field) => $bag->has($field) ? 'border-red-400' : 'border-gray-300';
@endphp

<div
    class="rounded-xl border {{ $isNew ? 'border-dashed border-gray-300 bg-gray-50' : 'border-gray-200 bg-white' }} p-4">
    <div class="mb-3 flex items-center justify-between gap-3">
        <p class="text-sm font-bold">{{ $isNew ? 'Tambah Varian' : $variant->size_ml . ' ml' }}</p>
        @unless ($isNew)
            <span class="text-xs text-muted">SKU {{ $variant->sku }}</span>
        @endunless
    </div>

    <form method="POST"
        action="{{ $isNew ? route('admin.variants.store', $product) : route('admin.variants.update', [$product, $variant]) }}"
        class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @csrf
        @unless ($isNew)
            @method('PUT')
        @endunless
        <input type="hidden" name="_form" value="{{ $key }}">

        <div>
            <label for="{{ $key }}_size" class="text-xs font-semibold text-muted">Ukuran (ml)</label>
            <input id="{{ $key }}_size" type="number" name="size_ml" min="1" max="1000"
                value="{{ $value('size_ml', $isNew ? '' : $variant->size_ml) }}" placeholder="30"
                class="{{ $input }} {{ $border('size_ml') }}">
        </div>

        <div>
            <label for="{{ $key }}_price" class="text-xs font-semibold text-muted">Harga (Rp)</label>
            <input id="{{ $key }}_price" type="number" name="price" min="1000" step="500"
                value="{{ $value('price', $isNew ? '' : $variant->price) }}" placeholder="89000"
                class="{{ $input }} {{ $border('price') }}">
        </div>

        <div>
            <label for="{{ $key }}_stock" class="text-xs font-semibold text-muted">Stok</label>
            <input id="{{ $key }}_stock" type="number" name="stock" min="0"
                value="{{ $value('stock', $isNew ? 25 : $variant->stock) }}"
                class="{{ $input }} {{ $border('stock') }}">
        </div>

        <div>
            <label for="{{ $key }}_weight" class="text-xs font-semibold text-muted">Berat (gram)</label>
            <input id="{{ $key }}_weight" type="number" name="weight_gram" min="1" max="5000"
                value="{{ $value('weight_gram', $isNew ? '' : $variant->weight_gram) }}" placeholder="140"
                class="{{ $input }} {{ $border('weight_gram') }}">
        </div>

        @if ($bag->any())
            <p class="text-xs text-red-600 sm:col-span-2 lg:col-span-4" role="alert">{{ $bag->first() }}</p>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3 sm:col-span-2 lg:col-span-4">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked($active)
                    class="h-4 w-4 rounded border-gray-300 accent-brand-dark">
                Aktif (tampil di toko)
            </label>

            <button type="submit"
                class="rounded-lg bg-brand-dark px-5 py-2 text-sm font-semibold text-white transition active:scale-95">
                {{ $isNew ? 'Tambah Varian' : 'Simpan' }}
            </button>
        </div>
    </form>

    @unless ($isNew)
        <div class="mt-3 border-t border-gray-100 pt-3">
            @if ($locked)
                <p class="text-xs text-muted">Varian ini sudah pernah dipesan sehingga tidak bisa dihapus. Hilangkan centang
                    Aktif untuk menyembunyikannya.</p>
            @else
                <div class="sm:w-44">
                    <x-confirm-modal variant="danger" label="Hapus Varian" :action="route('admin.variants.destroy', [$product, $variant])"
                        title="Hapus varian {{ $variant->size_ml }} ml?"
                        message="Varian ini akan dihapus permanen dari produk." confirm="Ya, hapus" cancel="Batal" />
                </div>
            @endif
        </div>
    @endunless
</div>
