<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveFinePaymentRequest;
use App\Models\FinePayment;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class FinePaymentController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,verified,rejected'],
            'rental' => ['nullable', 'integer', 'min:1'],
        ]);

        $search = $request->string('q')->trim()->toString();

        return view('fine-payments.index', [
            'records' => FinePayment::with(['rental.user', 'rental.returnRecord', 'verifier'])
                ->when($search !== '', fn ($query) => $query->whereHas('rental', fn ($rental) => $rental->where('code', 'like', '%'.$search.'%')))
                ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'rentals' => Rental::with(['user', 'returnRecord', 'finePayments'])
                ->where('status', 'returned')
                ->whereHas('returnRecord')
                ->latest()
                ->get(),
            'statuses' => ['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'],
            'types' => ['fine' => 'Denda keterlambatan', 'damage' => 'Biaya kerusakan'],
            'methods' => ['transfer_bank' => 'Transfer bank', 'qris' => 'QRIS', 'cash' => 'Tunai'],
        ]);
    }

    public function store(SaveFinePaymentRequest $request): RedirectResponse
    {
        $this->savePayment($request);

        return to_route('fine-payments.index')->with('success', 'Pembayaran denda/kerusakan berhasil dicatat.');
    }

    public function update(SaveFinePaymentRequest $request, FinePayment $finePayment): RedirectResponse
    {
        $this->savePayment($request, $finePayment);

        return to_route('fine-payments.index')->with('success', 'Pembayaran denda/kerusakan berhasil diperbarui.');
    }

    public function destroy(Request $request, FinePayment $finePayment): RedirectResponse
    {
        $proof = DB::transaction(function () use ($finePayment): ?string {
            $payment = FinePayment::lockForUpdate()->findOrFail($finePayment->id);

            if ($payment->status === 'verified') {
                throw ValidationException::withMessages(['payment' => 'Pembayaran terverifikasi tidak dapat dihapus.']);
            }

            $proof = $payment->proof_image;
            $payment->delete();

            return $proof;
        }, 3);

        if ($proof !== null) {
            Storage::disk('public')->delete($proof);
        }

        return to_route('fine-payments.index')->with('success', 'Pembayaran denda/kerusakan berhasil dihapus.');
    }

    private function savePayment(SaveFinePaymentRequest $request, ?FinePayment $existingPayment = null): FinePayment
    {
        $data = $request->validated();
        $newProof = null;
        $oldProof = null;

        try {
            $payment = DB::transaction(function () use ($request, $data, $existingPayment, &$newProof, &$oldProof): FinePayment {
                $rental = Rental::with('returnRecord')->lockForUpdate()->findOrFail($data['rental_id']);
                $payment = $existingPayment === null
                    ? new FinePayment
                    : FinePayment::lockForUpdate()->findOrFail($existingPayment->id);

                if ($rental->status !== 'returned' || $rental->returnRecord === null) {
                    throw ValidationException::withMessages(['rental_id' => 'Pembayaran tambahan hanya untuk penyewaan yang sudah diperiksa.']);
                }

                if ($payment->exists && $payment->rental_id !== $rental->id) {
                    throw ValidationException::withMessages(['rental_id' => 'Penyewaan pada pembayaran tambahan tidak dapat diubah.']);
                }

                if ($payment->exists && $payment->status === 'verified') {
                    throw ValidationException::withMessages(['status' => 'Pembayaran terverifikasi tidak dapat diubah.']);
                }

                if ($payment->exists && $payment->type !== $data['type']) {
                    throw ValidationException::withMessages(['type' => 'Jenis pembayaran tambahan tidak dapat diubah.']);
                }

                $amount = $data['type'] === 'fine'
                    ? (float) $rental->returnRecord->fine_amount
                    : (float) $rental->returnRecord->damage_fee;

                if ($amount <= 0) {
                    throw ValidationException::withMessages(['type' => 'Jenis pembayaran ini tidak memiliki nominal.']);
                }

                $oldProof = $payment->proof_image;

                if ($request->hasFile('proof_image')) {
                    $newProof = Storage::disk('public')->putFile('fine-payments', $request->file('proof_image'));

                    if ($newProof === false) {
                        $newProof = null;
                        throw ValidationException::withMessages(['proof_image' => 'Bukti pembayaran gagal disimpan.']);
                    }
                }

                $status = $data['status'];
                $payment->fill([
                    'rental_id' => $rental->id,
                    'type' => $data['type'],
                    'method' => $data['method'],
                    'amount' => $amount,
                    'proof_image' => $newProof ?? $oldProof,
                    'status' => $status,
                    'verified_by' => $status === 'pending' ? null : $request->user()->id,
                    'paid_at' => $status === 'verified' ? ($payment->paid_at ?? now()) : null,
                    'reject_reason' => $status === 'rejected' ? $data['reject_reason'] : null,
                ])->save();

                return $payment;
            }, 3);
        } catch (Throwable $exception) {
            if ($newProof !== null) {
                Storage::disk('public')->delete($newProof);
            }

            throw $exception;
        }

        if ($newProof !== null && $oldProof !== null && $newProof !== $oldProof) {
            Storage::disk('public')->delete($oldProof);
        }

        return $payment;
    }
}
