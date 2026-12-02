<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlatShippingRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShippingRateController extends Controller
{
    public function index()
    {
        return view('admin.shipping.index', [
            'rates' => FlatShippingRate::orderBy('province')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'rates' => ['required', 'array'],
            'rates.*.cost' => ['required', 'integer', 'min:0', 'max:1000000'],
            'rates.*.is_active' => ['required', 'boolean'],
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute tidak boleh kurang dari :min.',
            'max' => ':attribute tidak boleh lebih dari :max.',
        ], [
            'rates.*.cost' => 'Tarif',
            'rates.*.is_active' => 'Status',
        ]);

        DB::transaction(function () use ($data) {
            $rates = FlatShippingRate::whereIn('id', array_keys($data['rates']))->get()->keyBy('id');

            foreach ($data['rates'] as $id => $row) {
                $rates->get($id)?->update([
                    'cost' => (int) $row['cost'],
                    'is_active' => (bool) $row['is_active'],
                ]);
            }
        });

        return back()->with('success', 'Tarif pengiriman disimpan.');
    }
}
