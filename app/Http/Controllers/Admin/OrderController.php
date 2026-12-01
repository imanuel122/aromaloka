<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class OrderController extends Controller
{
    /** Tab status di daftar pesanan: kunci => [label, daftar status (null = semua)]. */
    private const TABS = [
        'semua' => ['Semua', null],
        'pending' => ['Menunggu Bayar', [Order::STATUS_PENDING]],
        'paid' => ['Perlu Diproses', [Order::STATUS_PAID]],
        'processing' => ['Diproses', [Order::STATUS_PROCESSING]],
        'shipped' => ['Dikirim', [Order::STATUS_SHIPPED]],
        'completed' => ['Selesai', [Order::STATUS_COMPLETED]],
        'closed' => ['Batal / Kedaluwarsa', [Order::STATUS_EXPIRED, Order::STATUS_CANCELLED]],
    ];

    public function index(Request $request)
    {
        $tab = $request->query('status', 'semua');
        $tab = is_string($tab) && isset(self::TABS[$tab]) ? $tab : 'semua';
        $search = trim((string) $request->query('q'));

        $query = Order::query()->latest('id');

        if ($statuses = self::TABS[$tab][1]) {
            $query->whereIn('status', $statuses);
        }

        if (filled($search)) {
            $like = '%' . $search . '%';

            $query->where(fn($q) => $q
                ->where('order_number', 'like', $like)
                ->orWhere('customer_name', 'like', $like)
                ->orWhere('customer_email', 'like', $like)
                ->orWhere('customer_phone', 'like', $like));
        }

        $counts = Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $tabs = collect(self::TABS)->map(fn($tabData) => [
            'label' => $tabData[0],
            'count' => $tabData[1] === null
                ? (int) $counts->sum()
                : (int) collect($tabData[1])->sum(fn($status) => $counts[$status] ?? 0),
        ]);

        return view('admin.orders.index', [
            'orders' => $query->paginate(15)->withQueryString(),
            'tabs' => $tabs,
            'tab' => $tab,
            'search' => $search,
        ]);
    }

    public function show(Order $order)
    {
        $order->load([
            'items',
            'payments' => fn($q) => $q->latest('id'),
            'logs' => fn($q) => $q->latest('id'),
        ]);

        return view('admin.orders.show', [
            'order' => $order,
            'payment' => $order->payments->first(),
            'couriers' => Order::COURIERS,
        ]);
    }

    public function process(Order $order, OrderService $service)
    {
        return $this->run(fn() => $service->process($order), 'Pesanan mulai diproses.');
    }

    public function ship(Request $request, Order $order, OrderService $service)
    {
        $data = $request->validate([
            'courier' => ['required', Rule::in(Order::COURIERS)],
            'tracking_number' => ['required', 'string', 'min:5', 'max:40', 'regex:/^[A-Za-z0-9\-]+$/'],
        ], [
            'required' => ':attribute wajib diisi.',
            'in' => ':attribute yang dipilih tidak valid.',
            'min' => ':attribute terlalu pendek (minimal :min karakter).',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'regex' => ':attribute hanya boleh berisi huruf, angka, dan tanda strip.',
        ], [
            'courier' => 'Kurir',
            'tracking_number' => 'Nomor resi',
        ]);

        return $this->run(
            fn() => $service->ship($order, $data['courier'], strtoupper($data['tracking_number'])),
            'Nomor resi tersimpan dan pesanan ditandai dikirim.'
        );
    }

    public function complete(Order $order, OrderService $service)
    {
        return $this->run(fn() => $service->complete($order), 'Pesanan ditandai selesai.');
    }

    public function note(Request $request, Order $order, OrderService $service)
    {
        $data = $request->validate([
            'note' => ['required', 'string', 'max:200'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
        ], [
            'note' => 'Catatan',
        ]);

        return $this->run(fn() => $service->addUpdate($order, trim($data['note'])), 'Catatan pengiriman ditambahkan.');
    }

    public function cancel(Request $request, Order $order, OrderService $service)
    {
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:200']]);

        return $this->run(
            fn() => $service->cancel($order, filled($data['reason'] ?? null) ? trim($data['reason']) : null),
            'Pesanan dibatalkan dan stok dikembalikan.'
        );
    }

    private function run(Closure $action, string $success)
    {
        try {
            $action();
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $success);
    }
}
