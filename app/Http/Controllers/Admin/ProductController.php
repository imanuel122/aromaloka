<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status', 'semua');
        $status = in_array($status, ['semua', 'aktif', 'nonaktif'], true) ? $status : 'semua';

        $query = Product::query()->with('variants')->orderByDesc('id');

        if (filled($search)) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($status === 'nonaktif') {
            $query->where('is_active', false);
        }

        return view('admin.products.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true]),
            'aromas' => Product::AROMAS,
            'orderedIds' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['image']);

        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($file = $request->file('image')) {
            $data['image'] = $this->storeImage($file, $data['name']);
        }

        $product = Product::create($data);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Produk dibuat. Tambahkan varian ukuran, harga, dan stok di bawah agar produk tampil di toko.');
    }

    public function edit(Product $product)
    {
        $product->load(['variants' => fn($q) => $q->orderBy('size_ml')]);

        // Varian yang sudah pernah dipesan tidak boleh dihapus
        $orderedIds = OrderItem::whereIn('product_variant_id', $product->variants->pluck('id'))
            ->pluck('product_variant_id')
            ->unique()
            ->all();

        return view('admin.products.form', [
            'product' => $product,
            'aromas' => Product::AROMAS,
            'orderedIds' => $orderedIds,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        unset($data['image']);

        $data['is_active'] = $request->boolean('is_active');

        if ($file = $request->file('image')) {
            $this->deleteImage($product->image);
            $data['image'] = $this->storeImage($file, $data['name']);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($product->image);
            $data['image'] = null;
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Perubahan produk disimpan.');
    }

    public function destroy(Product $product)
    {
        $ordered = OrderItem::whereIn('product_variant_id', $product->variants()->pluck('id'))->exists();

        if ($ordered) {
            return back()->with('error', 'Produk ini sudah pernah dipesan sehingga tidak bisa dihapus. Nonaktifkan saja agar tidak tampil di toko.');
        }

        $this->deleteImage($product->image);
        $product->delete(); // varian ikut terhapus (cascade)

        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'aroma_family' => ['required', Rule::in(array_keys(Product::AROMAS))],
            'description' => ['nullable', 'string', 'max:500'],
            'top_notes' => ['nullable', 'string', 'max:150'],
            'middle_notes' => ['nullable', 'string', 'max:150'],
            'base_notes' => ['nullable', 'string', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'in' => ':attribute yang dipilih tidak valid.',
            'image' => 'File harus berupa gambar.',
            'mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'uploaded' => 'Gambar gagal diunggah. Pastikan ukurannya di bawah 2 MB.',
        ], [
            'name' => 'Nama produk',
            'aroma_family' => 'Kategori aroma',
            'description' => 'Deskripsi',
            'top_notes' => 'Top note',
            'middle_notes' => 'Middle note',
            'base_notes' => 'Base note',
            'image' => 'Gambar',
        ]);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /** Menyimpan gambar ke public/images/products dan mengembalikan jalurnya relatif terhadap public/images. */
    private function storeImage(UploadedFile $file, string $name): string
    {
        File::ensureDirectoryExists(public_path('images/products'));

        $filename = (Str::slug($name) ?: 'produk') . '-' . Str::lower(Str::random(6)) . '.' . $file->extension();
        $file->move(public_path('images/products'), $filename);

        return 'products/' . $filename;
    }

    /** Hanya menghapus file di folder products agar gambar bawaan tidak ikut terhapus. */
    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'products/')) {
            File::delete(public_path('images/' . $path));
        }
    }
}
