<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    // Menampilkan daftar pembayaran untuk Admin
    public function index()
    {
        $payments = Payment::with([
            'rental.user',
            'paymentMethod',
            'recorder'
        ])
            ->latest()
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    // Menampilkan form pembayaran Admin
    public function create()
    {
        $rentals = Rental::with('user')
            ->where('status', 'disetujui')
            ->get();

        $paymentMethods = PaymentMethod::where('is_active', true)
            ->get();

        return view('payments.create', compact(
            'rentals',
            'paymentMethods'
        ));
    }

    // Menyimpan pembayaran melalui form Admin
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rental_id' => ['required', 'exists:rentals,id'],
            'payment_method_id' => ['required', 'exists:payment_methods,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'paid_at' => ['required', 'date'],
            'proof_path' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048'
            ],
        ]);

        $rental = Rental::findOrFail($validated['rental_id']);

        // Memastikan pengajuan sewa sudah disetujui
        if ($rental->status !== 'disetujui') {
            return back()
                ->withErrors([
                    'rental_id' => 'Pembayaran hanya dapat dicatat untuk sewa yang sudah disetujui.'
                ])
                ->withInput();
        }

        // Memastikan jumlah pembayaran sesuai total biaya sewa
        if ((float) $validated['amount'] !== (float) $rental->total_biaya) {
            return back()
                ->withErrors([
                    'amount' => 'Jumlah pembayaran harus sama dengan total biaya sewa.'
                ])
                ->withInput();
        }

        // Memastikan transaksi belum memiliki pembayaran
        if (Payment::where('rental_id', $rental->id)->exists()) {
            return back()
                ->withErrors([
                    'rental_id' => 'Pembayaran untuk transaksi sewa ini sudah dicatat.'
                ])
                ->withInput();
        }

        // Memastikan metode pembayaran masih aktif
        $paymentMethod = PaymentMethod::where('id', $validated['payment_method_id'])
            ->where('is_active', true)
            ->first();

        if (!$paymentMethod) {
            return back()
                ->withErrors([
                    'payment_method_id' => 'Metode pembayaran tidak aktif.'
                ])
                ->withInput();
        }

        $proofPath = null;

        if ($request->hasFile('proof_path')) {
            $proofPath = $request->file('proof_path')
                ->store('payment-proofs', 'public');
        }

        DB::transaction(function () use ($validated, $rental, $proofPath) {
            Payment::create([
                'rental_id' => $rental->id,
                'payment_method_id' => $validated['payment_method_id'],
                'recorded_by' => Auth::id(),
                'amount' => $validated['amount'],
                'paid_at' => $validated['paid_at'],
                'proof_path' => $proofPath,
            ]);
        });

        return redirect()
            ->route('payments.index')
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    // Menampilkan halaman checkout untuk Penyewa
    public function createForTenant(Rental $rental)
    {
        abort_unless($rental->user_id === Auth::id(), 403);

        if (
            $rental->status !== 'menunggu_pembayaran' ||
            !$rental->expires_at ||
            $rental->expires_at->isPast()
        ) {
            return redirect()
                ->route('rentals.index')
                ->with('error', 'Waktu pembayaran sudah berakhir atau pesanan tidak dapat dibayar.');
        }

        if (Payment::where('rental_id', $rental->id)->exists()) {
            return redirect()
                ->route('rentals.index')
                ->with('error', 'Pembayaran untuk pesanan ini sudah dibuat.');
        }

        $rental->load('details.perlengkapan');

        $paymentMethods = PaymentMethod::where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('payments.customer-create', compact(
            'rental',
            'paymentMethods'
        ));
    }

    // Menyimpan pilihan pembayaran dari Penyewa
    public function storeForTenant(Request $request, Rental $rental)
    {
        abort_unless($rental->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'payment_method_id' => [
                'required',
                'exists:payment_methods,id'
            ],
            'proof_path' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048'
            ],
        ]);

        $paymentMethod = PaymentMethod::where(
            'id',
            $validated['payment_method_id']
        )
            ->where('is_active', true)
            ->first();

        if (!$paymentMethod) {
            throw ValidationException::withMessages([
                'payment_method_id' => 'Metode pembayaran tidak aktif.'
            ]);
        }

        $namaMetode = strtolower(trim($paymentMethod->name));

        $isTunai = $namaMetode === 'tunai';
        $isTransfer = $namaMetode === 'transfer bank bca';
        $isQris = $namaMetode === 'qris';

        if (!$isTunai && !$isTransfer && !$isQris) {
            throw ValidationException::withMessages([
                'payment_method_id' => 'Metode pembayaran tidak dikenali.'
            ]);
        }

        // Bukti pembayaran wajib untuk Transfer BCA dan QRIS
        if (!$isTunai && !$request->hasFile('proof_path')) {
            throw ValidationException::withMessages([
                'proof_path' => 'Bukti pembayaran wajib diunggah untuk Transfer Bank BCA atau QRIS.'
            ]);
        }

        $proofPath = null;

        if ($request->hasFile('proof_path')) {
            $proofPath = $request->file('proof_path')
                ->store('payment-proofs', 'public');
        }

        DB::transaction(function () use (
            $rental,
            $paymentMethod,
            $isTunai,
            $proofPath
        ) {
            // Mengunci transaksi agar tidak diproses bersamaan
            $pesanan = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->user_id !== Auth::id()) {
                abort(403);
            }

            if (
                $pesanan->status !== 'menunggu_pembayaran' ||
                !$pesanan->expires_at ||
                $pesanan->expires_at->isPast()
            ) {
                throw ValidationException::withMessages([
                    'payment_method_id' => 'Pesanan sudah kedaluwarsa atau tidak dapat dibayar.'
                ]);
            }

            // Memastikan belum ada pembayaran untuk transaksi ini
            if (Payment::where('rental_id', $pesanan->id)->exists()) {
                throw ValidationException::withMessages([
                    'payment_method_id' => 'Pembayaran untuk pesanan ini sudah dibuat.'
                ]);
            }

            $payment = new Payment();

            $payment->rental_id = $pesanan->id;
            $payment->payment_method_id = $paymentMethod->id;
            $payment->submitted_by = Auth::id();
            $payment->recorded_by = null;
            $payment->amount = $pesanan->total_biaya;
            $payment->proof_path = $proofPath;

            if ($isTunai) {
                // Pembayaran tunai menunggu konfirmasi Admin
                $payment->status = 'menunggu_pembayaran';
                $payment->paid_at = null;

                $pesanan->expires_at = now()->addHours(24);
                $pesanan->status = 'menunggu_pembayaran';
            } else {
                // Transfer dan QRIS menunggu verifikasi bukti
                $payment->status = 'menunggu_verifikasi';
                $payment->paid_at = now();

                $pesanan->expires_at = null;
                $pesanan->status = 'menunggu_verifikasi';
            }

            $payment->save();
            $pesanan->save();
        });

        return redirect()
            ->route('rentals.index')
            ->with('success', 'Pilihan pembayaran berhasil disimpan.');
    }

    // Menampilkan detail pembayaran untuk Admin
    public function show(Payment $payment)
    {
        $payment->load([
            'rental.user',
            'paymentMethod',
            'recorder',
            'verifier'
        ]);

        return view('payments.show', compact('payment'));
    }

    // Memverifikasi pembayaran atau menerima pembayaran tunai
    public function verify(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $pembayaran = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $rental = Rental::whereKey($pembayaran->rental_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($pembayaran->status, [
                'menunggu_verifikasi',
                'menunggu_pembayaran',
            ], true)) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah diproses sebelumnya.'
                ]);
            }

            $namaMetode = strtolower(trim(
                $pembayaran->paymentMethod->name
            ));

            // Memastikan status pembayaran sesuai metode
            if (
                $namaMetode === 'tunai' &&
                $pembayaran->status !== 'menunggu_pembayaran'
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'Status pembayaran tunai tidak sesuai.'
                ]);
            }

            if (
                $namaMetode !== 'tunai' &&
                $pembayaran->status !== 'menunggu_verifikasi'
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran belum memiliki bukti untuk diverifikasi.'
                ]);
            }

            $pembayaran->status = 'terverifikasi';
            $pembayaran->verified_by = Auth::id();
            $pembayaran->verified_at = now();

            if ($namaMetode === 'tunai') {
                // Mencatat Admin yang menerima uang tunai
                $pembayaran->recorded_by = Auth::id();
                $pembayaran->paid_at = now();
            }

            $pembayaran->save();

            // Mengubah status penyewaan setelah pembayaran diterima
            $rental->status = 'disetujui';
            $rental->expires_at = null;
            $rental->save();
        });

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    // Menolak pembayaran dan melepaskan stok pesanan
    public function reject(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $pembayaran = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $rental = Rental::whereKey($pembayaran->rental_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($pembayaran->status, [
                'menunggu_verifikasi',
                'menunggu_pembayaran',
            ], true)) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah diproses sebelumnya.'
                ]);
            }

            $pembayaran->status = 'ditolak';
            $pembayaran->verified_by = Auth::id();
            $pembayaran->verified_at = now();
            $pembayaran->save();

            // Mengubah status rental agar stok tidak lagi terhitung terpesan
            $rental->status = 'ditolak';
            $rental->expires_at = null;
            $rental->save();
        });

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', 'Pembayaran ditolak dan stok pesanan dilepaskan.');
    }
}
