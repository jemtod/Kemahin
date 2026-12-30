<?php

namespace App\Http\Requests;

use App\Models\FinePayment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveFinePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('record_fine_payments') ?? false;
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $payment = $this->route('fine_payment');
        $rentalRule = Rule::unique('fine_payments', 'rental_id')
            ->where(fn ($query) => $query->where('type', $this->input('type')));

        if ($payment instanceof FinePayment) {
            $rentalRule->ignore($payment->id);
        }

        return [
            'rental_id' => ['required', 'integer', 'exists:rentals,id', $rentalRule],
            'type' => ['required', Rule::in(['fine', 'damage'])],
            'method' => ['required', Rule::in(['transfer_bank', 'qris', 'cash'])],
            'status' => ['required', Rule::in(['pending', 'verified', 'rejected'])],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'reject_reason' => ['nullable', 'required_if:status,rejected', 'string', 'max:2000'],
            'amount' => ['prohibited'],
            'verified_by' => ['prohibited'],
            'paid_at' => ['prohibited'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'rental_id.unique' => 'Jenis pembayaran ini sudah dicatat untuk penyewaan tersebut.',
            'reject_reason.required_if' => 'Isi alasan penolakan pembayaran.',
        ];
    }
}
