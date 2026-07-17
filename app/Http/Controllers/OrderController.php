<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Proses pembelian tiket.
     */
    public function store(Request $request)
    {
        $request->validate([
            'event_id'       => ['required', 'exists:events,id'],
            'tikets'         => ['required', 'array'],
            'tikets.*'       => ['integer', 'min:0'],
        ]);

        $event = Event::findOrFail($request->event_id);

        // Pastikan event belum selesai
        if ($event->tanggal_waktu->lt(now()->subHours(3))) {
            return back()->with('error', 'Event ini sudah selesai. Pembelian tiket tidak tersedia.');
        }

        // Filter tiket yang dibeli (qty > 0)
        $ticketsToBuy = collect($request->tikets)->filter(fn($qty) => $qty > 0);

        if ($ticketsToBuy->isEmpty()) {
            return back()->with('error', 'Pilih minimal 1 tiket terlebih dahulu.');
        }

        DB::beginTransaction();

        try {
            $totalHarga = 0;
            $orderDetails = [];

            foreach ($ticketsToBuy as $tiketId => $jumlah) {
                $tiket = Tiket::where('id', $tiketId)
                              ->where('event_id', $event->id)
                              ->lockForUpdate()
                              ->firstOrFail();

                if ($tiket->stok < $jumlah) {
                    DB::rollBack();
                    return back()->with('error', "Stok tiket \"{$tiket->tipe}\" tidak mencukupi. Tersisa {$tiket->stok}.");
                }

                $subtotal      = $tiket->harga * $jumlah;
                $totalHarga   += $subtotal;
                $orderDetails[] = [
                    'tiket_id'       => $tiket->id,
                    'jumlah'         => $jumlah,
                    'subtotal_harga' => $subtotal,
                ];

                // Kurangi stok
                $tiket->decrement('stok', $jumlah);
            }

            // Buat Order
            $order = Order::create([
                'user_id'     => auth()->id(),
                'event_id'    => $event->id,
                'order_date'  => now(),
                'total_harga' => $totalHarga,
            ]);

            // Buat Detail Order
            foreach ($orderDetails as $detail) {
                $order->detailOrders()->create($detail);
            }

            DB::commit();

            return redirect()->route('events.show', $event)
                             ->with('success', 'Pembelian berhasil! Terima kasih sudah membeli tiket.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }
    }
}
