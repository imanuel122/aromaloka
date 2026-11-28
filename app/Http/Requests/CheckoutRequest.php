<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Menghapus spasi, strip, titik, dan kurung dari nomor HP sebelum divalidasi. */
    protected function prepareForValidation(): void
    {
        if ($this->has('customer_phone')) {
            $this->merge([
                'customer_phone' => preg_replace('/[\s\-().]/', '', (string) $this->input('customer_phone')),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['required', 'email:rfc', 'max:150'],
            'customer_phone' => ['required', 'regex:/^(\+62|62|0)8\d{8,12}$/'],
            'province' => ['required', Rule::exists('flat_shipping_rates', 'province')->where('is_active', true)],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'digits:5'],
            'shipping_address' => ['required', 'string', 'min:10', 'max:300'],
            'courier' => ['required', Rule::in(Order::COURIERS)],
            'notes' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'min' => ':attribute terlalu pendek (minimal :min karakter).',
            'digits' => ':attribute harus berupa :digits angka.',
            'regex' => 'Format :attribute tidak valid. Contoh: 081234567890.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'in' => ':attribute yang dipilih tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'Nama lengkap',
            'customer_email' => 'Email',
            'customer_phone' => 'Nomor HP',
            'province' => 'Provinsi',
            'city' => 'Kota/kabupaten',
            'postal_code' => 'Kode pos',
            'shipping_address' => 'Alamat lengkap',
            'courier' => 'Metode pengiriman',
            'notes' => 'Catatan',
        ];
    }
}
