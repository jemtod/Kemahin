<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveReturnRequest;
use App\Models\Item;
use App\Models\Rental;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class ReturnController extends Controller
{
    public function store(SaveReturnRequest $request, Rental $rental): RedirectResponse
    {
        $data = $request->validated();
        $conditionPhoto = null;

        if ($request->hasFile('condition_photo')) {
            $conditionPhoto = Storage::disk('public')->putFile('returns', $request->file('condition_photo'));

            if ($conditionPhoto === false) {
                throw ValidationException::withMessages(['condition_photo' => 'Foto kondisi gagal disimpan. Silakan unggah kembali.']);
            }
        }

        try {
            DB::transaction(function () use ($request, $rental, $data, $conditionPhoto): void {
                $lockedRental = Rental::with(['items'])->lockForUpdate()->findOrFail($rental->id);

                if ($lockedRental->status !== 'rented' || $lockedRental->returnRecord()->exists()) {
                    throw ValidationException::withMessages(['rental' => 'Hanya penyewaan yang sedang dipakai dan belum diperiksa yang dapat dikembalikan.']);
                }

                $returnedAt = CarbonImmutable::now();
                $dueDate = CarbonImmutable::parse($lockedRental->end_date->toDateString())->startOfDay();
                $returnDate = $returnedAt->startOfDay();
                $lateDays = $returnDate->greaterThan($dueDate) ? (int) $dueDate->diffInDays($returnDate) : 0;
                $fineAmount = round($lockedRental->items->sum(
                    fn (Item $item): float => (float) $item->pivot->price_per_day * (int) $item->pivot->qty * $lateDays,
                ), 2);

                if ($fineAmount > 9999999999.99) {
                    throw ValidationException::withMessages(['rental' => 'Denda keterlambatan melebihi batas pencatatan. Hubungi administrator.']);
                }

                $lockedRental->returnRecord()->create([
                    'returned_at' => $returnedAt,
                    'late_days' => $lateDays,
                    'fine_amount' => $fineAmount,
                    'damage_fee' => $data['damage_fee'] ?? 0,
                    'condition_notes' => $data['condition_notes'],
                    'condition_photo' => $conditionPhoto,
                    'checked_by' => $request->user()->id,
                ]);

                $lockedRental->update(['status' => 'returned']);
            }, 3);
        } catch (Throwable $exception) {
            if ($conditionPhoto !== null) {
                Storage::disk('public')->delete($conditionPhoto);
            }

            throw $exception;
        }

        return to_route('rentals.index')->with('success', 'Pengembalian barang berhasil dicatat.');
    }
}
