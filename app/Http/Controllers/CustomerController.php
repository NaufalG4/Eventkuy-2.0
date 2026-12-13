<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Promo;
use App\Models\Ticket;
use App\Models\TicketCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function dashboard(): View
    {
        $events = Event::with(['categories', 'organizer'])
            ->where('status_event', 'Disetujui')
            ->orderBy('tanggal_event')
            ->get();

        return view('Dashboardcus', [
            'recommendedEvents' => $events,
            'nearestEvents' => $events->sortBy('tanggal_event'),
        ]);
    }

    public function allEvents(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));
        $sort = (string) $request->query('sort', 'terbaru');

        $availableCategories = Event::where('status_event', 'Disetujui')
            ->whereNotNull('kategori_event')
            ->distinct()
            ->orderBy('kategori_event')
            ->pluck('kategori_event');

        $events = Event::with(['categories', 'organizer'])
            ->where('status_event', 'Disetujui')
            ->when($query !== '', function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('judul', 'like', "%{$query}%")
                        ->orWhere('venue', 'like', "%{$query}%")
                        ->orWhere('kategori_event', 'like', "%{$query}%")
                        ->orWhere('deskripsi', 'like', "%{$query}%");
                });
            })
            ->when($selectedCategory !== '', function ($q) use ($selectedCategory) {
                $q->where(function ($sub) use ($selectedCategory) {
                    $sub->where('kategori_event', $selectedCategory)
                        ->orWhereHas('categories', fn ($cat) => $cat->where('nama_kategori', $selectedCategory));
                });
            })
            ->when($sort === 'termurah', fn ($q) => $q->withMin('categories', 'harga')->orderBy('categories_min_harga'))
            ->when($sort === 'termahal', fn ($q) => $q->withMin('categories', 'harga')->orderByDesc('categories_min_harga'))
            ->when(! in_array($sort, ['termurah', 'termahal'], true), fn ($q) => $q->orderBy('tanggal_event'))
            ->get();

        return view('AllEvent', [
            'events' => $events,
            'searchQuery' => $query,
            'selectedCategory' => $selectedCategory,
            'sort' => $sort,
            'availableCategories' => $availableCategories,
        ]);
    }

    public function showEvent(?Event $event = null): View
    {
        if (! $event) {
            $event = Event::with(['categories', 'organizer'])
                ->where('status_event', 'Disetujui')
                ->firstOrFail();
        } else {
            $event->load(['categories', 'organizer']);
        }

        return view('CardClick', compact('event'));
    }

    public function checkoutForm(Request $request): View|RedirectResponse
    {
        $categoryId = $request->query('category_id');
        $quantity = max(1, (int) $request->query('quantity', 1));

        $category = $categoryId
            ? TicketCategory::with('event')->findOrFail($categoryId)
            : TicketCategory::with('event')
                ->whereHas('event', fn ($q) => $q->where('status_event', 'Disetujui'))
                ->first();

        if (! $category) {
            return redirect()->route('events.index')->with('error', 'Belum ada kategori tiket yang tersedia.');
        }

        $lastOrder = Order::where('user_id', Auth::id())->latest()->first();
        $userId = Auth::id();
        $activePromos = Promo::where('aktif', true)
            ->whereColumn('terpakai', '<', 'kuota')
            ->get()
            ->filter(fn ($p) => $p->isValid() && (! $userId || ! $p->hasBeenUsedBy($userId)))
            ->take(3);

        return view('Pembayaran', [
            'event' => $category->event,
            'category' => $category,
            'quantity' => min($quantity, max(1, $category->sisaKuota())),
            'lastOrder' => $lastOrder,
            'activePromos' => $activePromos,
        ]);
    }

    public function processCheckout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ticket_category_id' => ['required', 'exists:ticket_categories,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'nama_pemesan' => ['required', 'string', 'max:255'],
            'email_pemesan' => ['required', 'email', 'max:255'],
            'no_hp_pemesan' => ['required', 'string', 'max:30'],
            'nomor_identitas' => ['required', 'string', 'max:50'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:laki-laki,perempuan'],
            'metode_pembayaran' => ['nullable', 'string', 'max:50'],
            'kode_promo' => ['nullable', 'string', 'max:50'],
        ]);

        $category = TicketCategory::with('event')->findOrFail($validated['ticket_category_id']);

        if ($category->sisaKuota() < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Kuota tiket tidak mencukupi. Sisa kuota: ' . $category->sisaKuota()])->withInput();
        }

        $user = Auth::user();
        $profileUpdates = [];
        if (! $user->no_hp) {
            $profileUpdates['no_hp'] = $validated['no_hp_pemesan'];
        }
        if (! $user->nomor_identitas) {
            $profileUpdates['nomor_identitas'] = $validated['nomor_identitas'];
        }
        if (! $user->tanggal_lahir && ! empty($validated['tanggal_lahir'])) {
            $profileUpdates['tanggal_lahir'] = $validated['tanggal_lahir'];
        }
        if (! $user->jenis_kelamin && ! empty($validated['jenis_kelamin'])) {
            $profileUpdates['jenis_kelamin'] = $validated['jenis_kelamin'];
        }
        if (! empty($profileUpdates)) {
            $user->update($profileUpdates);
        }

        $subtotal = (int) $category->harga * (int) $validated['quantity'];
        $diskon = 0;
        $appliedCode = null;
        $rawCode = strtoupper(trim((string) ($validated['kode_promo'] ?? '')));

        if ($rawCode !== '') {
            $promo = Promo::where('kode', $rawCode)->first();
            if (! $promo || ! $promo->isValid()) {
                return back()->withErrors(['kode_promo' => 'Kode promo tidak valid atau sudah habis/kedaluwarsa.'])->withInput();
            }
            if ($promo->hasBeenUsedBy($user->id)) {
                return back()->withErrors(['kode_promo' => 'Kode promo ini sudah pernah Anda gunakan. Setiap kode promo hanya berlaku 1x per akun.'])->withInput();
            }
            $diskon = $promo->calculateDiscount($subtotal);
            $appliedCode = $promo->kode;
            $promo->increment('terpakai');
        }

        $order = Order::create([
            'order_number' => 'EK-' . strtoupper(Str::random(8)),
            'user_id' => $user->id,
            'event_id' => $category->event_id,
            'ticket_category_id' => $category->id,
            'nama_pemesan' => $validated['nama_pemesan'],
            'email_pemesan' => $validated['email_pemesan'],
            'no_hp_pemesan' => $validated['no_hp_pemesan'],
            'nomor_identitas' => $validated['nomor_identitas'],
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
            'quantity' => $validated['quantity'],
            'kode_promo' => $appliedCode,
            'diskon' => $diskon,
            'total_harga' => max(0, $subtotal - $diskon),
            'metode_pembayaran' => $validated['metode_pembayaran'] ?? 'Transfer Bank',
            'status_pembayaran' => 'Belum Bayar',
            'expires_at' => now()->addHours(24),
        ]);

        return redirect()->route('customer.pay', $order);
    }

    public function showPayment(?Order $order = null): View|RedirectResponse
    {
        Order::expireOverdueOrders();

        if (! $order) {
            $order = Order::with(['event', 'category'])
                ->where('user_id', Auth::id())
                ->latest()
                ->first();

            if (! $order) {
                return redirect()->route('events.index');
            }
        } else {
            abort_if($order->user_id !== Auth::id(), 403);
            $order->load(['event', 'category']);
        }

        return view('Bayar', compact('order'));
    }

    public function confirmPayment(Order $order): RedirectResponse
    {
        abort_if($order->user_id !== Auth::id(), 403);
        Order::expireOverdueOrders();
        $order->refresh();

        if ($order->status_pembayaran === 'Sudah Bayar') {
            return redirect()->route('customer.ticket', $order);
        }

        if ($order->status_pembayaran === 'Dibatalkan') {
            return redirect()->route('customer.pay', $order)
                ->with('error', 'Batas waktu pembayaran telah berakhir. Silakan buat pesanan baru.');
        }

        DB::transaction(function () use ($order) {
            $category = TicketCategory::lockForUpdate()->findOrFail($order->ticket_category_id);

            if ($category->sisaKuota() < $order->quantity) {
                abort(422, 'Kuota tiket sudah habis.');
            }

            $category->increment('terjual', $order->quantity);
            if ($category->sisaKuota() <= 0) {
                $category->update(['status_kategori' => 'Habis']);
            }

            $order->update([
                'status_pembayaran' => 'Sudah Bayar',
                'paid_at' => now(),
            ]);

            for ($i = 0; $i < $order->quantity; $i++) {
                Ticket::create([
                    'order_id' => $order->id,
                    'kode_tiket' => strtoupper(Str::random(3) . '-' . Str::random(3) . '-' . Str::random(3)),
                    'status_tiket' => 'Aktif',
                ]);
            }
        });

        return redirect()->route('customer.ticket', $order)->with('success', 'Pembayaran berhasil! Tiket Anda sudah aktif.');
    }

    public function checkPromo(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->query('kode', '')));
        $subtotal = max(0, (int) $request->query('subtotal', 0));

        if ($code === '') {
            return response()->json(['valid' => false, 'message' => 'Masukkan kode promo terlebih dahulu.', 'diskon' => 0, 'total' => $subtotal]);
        }

        $promo = Promo::where('kode', $code)->first();
        if (! $promo || ! $promo->isValid()) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak ditemukan atau sudah habis.', 'diskon' => 0, 'total' => $subtotal]);
        }

        if (Auth::check() && $promo->hasBeenUsedBy(Auth::id())) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode promo ini sudah pernah Anda gunakan (maksimal 1x per akun).',
                'diskon' => 0,
                'total' => $subtotal,
            ]);
        }

        $diskon = $promo->calculateDiscount($subtotal);

        return response()->json([
            'valid' => true,
            'kode' => $promo->kode,
            'message' => $promo->deskripsi . ' berhasil diterapkan!',
            'diskon' => $diskon,
            'total' => max(0, $subtotal - $diskon),
        ]);
    }

    public function cancelOrder(Order $order): RedirectResponse
    {
        abort_if($order->user_id !== Auth::id(), 403);

        if ($order->status_pembayaran !== 'Belum Bayar') {
            return back()->with('error', 'Hanya pesanan yang belum dibayar yang dapat dibatalkan langsung.');
        }

        if ($order->kode_promo) {
            Promo::where('kode', $order->kode_promo)->where('terpakai', '>', 0)->decrement('terpakai');
        }

        $order->delete();

        return redirect()->route('customer.history')->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function requestRefund(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->user_id !== Auth::id(), 403);
        $order->load('tickets');

        if ($order->status_pembayaran !== 'Sudah Bayar') {
            return back()->with('error', 'Pesanan ini tidak memenuhi syarat pengajuan refund.');
        }

        if ($order->hasUsedTickets()) {
            return back()->with('error', 'Tiket pada pesanan ini sudah digunakan untuk masuk event, sehingga tidak dapat direfund.');
        }

        $validated = $request->validate([
            'refund_method' => ['required', 'string', 'max:100'],
            'refund_account' => ['required', 'string', 'min:5', 'max:150'],
            'refund_reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $order->update([
            'status_pembayaran' => 'Menunggu Refund',
            'refund_method' => $validated['refund_method'],
            'refund_account' => $validated['refund_account'],
            'refund_reason' => $validated['refund_reason'],
            'refund_requested_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan refund berhasil dikirim dan sedang menunggu persetujuan Admin.');
    }

    public function showTicket(?Order $order = null): View|RedirectResponse
    {
        if (! $order) {
            $order = Order::with(['event', 'category', 'tickets'])
                ->where('user_id', Auth::id())
                ->where('status_pembayaran', 'Sudah Bayar')
                ->latest()
                ->first();

            if (! $order) {
                return redirect()->route('customer.history');
            }
        } else {
            abort_if($order->user_id !== Auth::id(), 403);
            $order->load(['event', 'category', 'tickets']);
        }

        return view('TampilanTiket', compact('order'));
    }

    public function history(): View
    {
        Order::expireOverdueOrders();

        $orders = Order::with(['event', 'category', 'tickets'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('HistoryUser', compact('orders'));
    }

    public function organizerRequestForm(): View
    {
        return view('AjukanOrganizer', [
            'user' => Auth::user(),
        ]);
    }

    public function submitOrganizerRequest(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user->organizer_request_status === 'pending') {
            return back()->with('info', 'Pengajuan Anda masih menunggu persetujuan Admin.');
        }

        $validated = $request->validate([
            'no_hp' => ['required', 'string', 'max:30'],
            'organizer_reason' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $user->update([
            'no_hp' => $validated['no_hp'],
            'organizer_reason' => $validated['organizer_reason'],
            'organizer_request_status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan menjadi Organizer berhasil dikirim. Mohon tunggu persetujuan Admin.');
    }
}
