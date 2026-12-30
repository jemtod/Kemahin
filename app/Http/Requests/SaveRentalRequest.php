<?php

namespace App\Http\Requests;

use App\Models\Rental;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveRentalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if ($user === null || (! $user->can('manage_rentals') && ! $user->can('create_rentals'))) {
            return false;
        }

        $rental = $this->route('rental');

        if (! $rental instanceof Rental || $user->can('manage_rentals')) {
            return true;
        }

        return $rental->user_id === $user->id
            && $rental->status === 'pending'
            && ! $rental->payment()->exists();
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $canManage = $this->user()->can('manage_rentals');
        $rental = $this->route('rental');
        $startRules = ['required', 'date_format:Y-m-d'];

        if (! $rental instanceof Rental || $this->input('start_date') !== $rental->start_date->format('Y-m-d')) {
            $startRules[] = 'after_or_equal:today';
        }

        return [
            'user_id' => $canManage ? ['required', 'integer', 'exists:users,id'] : ['prohibited'],
            'start_date' => $startRules,
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => $canManage ? [
                'required',
                Rule::in($rental instanceof Rental
                    ? ['pending', 'approved', 'rented', 'cancelled', 'rejected']
                    : ['pending']),
            ] : ['prohibited'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*' => ['required', 'array:item_id,qty'],
            'items.*.item_id' => ['required', 'integer', 'distinct', 'exists:items,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:1000'],
            'total_price' => ['prohibited'],
            'code' => ['prohibited'],
        ];
    }

    /**
     * @return array<callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $user = $this->user();

            if ($this->input('status') === 'rented' && $user?->can('manage_rentals') && ! $user->can('handover_items')) {
                $validator->errors()->add('status', 'Akses serah-terima barang tidak tersedia.');
            }
        }];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'start_date.after_or_equal' => 'Tanggal mulai harus hari ini atau setelahnya.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'items.required' => 'Pilih minimal satu barang untuk disewa.',
            'items.*.item_id.distinct' => 'Barang yang sama cukup ditambahkan satu kali.',
            'items.*.qty.min' => 'Jumlah barang minimal satu.',
        ];
    }
}
