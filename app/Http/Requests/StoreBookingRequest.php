<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'service_id' => 'required|exists:services,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|date_format:H:i',
            'staff_id' => 'nullable|exists:staffs,id',
            'notes' => 'nullable|string|max:1000',
            'dp_proof' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'payment_method' => 'required|in:cash,bank transfer,credit card',
        ];
    }

    public function messages(): array
    {
        return [
            'service_id.required' => 'Silakan pilih layanan',
            'booking_date.required' => 'Tanggal booking harus diisi',
            'booking_date.after_or_equal' => 'Tanggal booking harus hari ini atau kemudian',
            'booking_time.required' => 'Waktu booking harus diisi',
            'payment_method.required' => 'Pilih metode pembayaran',
        ];
    }
}
