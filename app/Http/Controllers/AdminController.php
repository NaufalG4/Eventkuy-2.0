<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Promo;
use App\Models\TicketCategory;
use Illuminate\Support\Str;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $totalUsers = User::count();
        $totalEvents = Event::count();
        $paidOrders = Order::where('status_pembayaran', 'Sudah Bayar');
        $totalTransactions = (clone $paidOrders)->count();
        $totalRevenue = (clone $paidOrders)->sum('total_harga');
        $pendingEvents = Event::with('organizer')
            ->where('status_event', 'Menunggu Moderasi')
            ->latest()
            ->get();
        $pendingOrganizersCount = User::where('organizer_request_status', 'pending')->count();
        $recentOrders = Order::with(['event', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $eventsForChart = Event::with([
            'categories',
            'orders' => fn ($q) => $q->where('status_pembayaran', 'Sudah Bayar'),
        ])->get();

        $chartEventLabels = $eventsForChart->pluck('judul')->values();
        $chartEventRevenue = $eventsForChart->map(fn ($e) => (int) $e->orders->sum('total_harga'))->values();
        $chartEventTickets = $eventsForChart->map(fn ($e) => (int) $e->categories->sum('terjual'))->values();

        $roleCounts = [
            User::where('role_pengguna', 'Customer')->count(),
            User::where('role_pengguna', 'Organizer')->count(),
            User::where('role_pengguna', 'Admin')->count(),
        ];

        return view('Admin.DashboardAdmin', compact(
            'totalUsers',
            'totalEvents',
            'totalTransactions',
            'totalRevenue',
            'pendingEvents',
            'pendingOrganizersCount',
            'recentOrders',
            'chartEventLabels',
            'chartEventRevenue',
            'chartEventTickets',
            'roleCounts'
        ));
    }

    public function moderation(): View
    {
        $events = Event::with('organizer')->latest()->get();

        return view('Admin.ModerasiEvent', compact('events'));
    }

    public function approveEvent(Event $event): RedirectResponse
    {
        $event->update([
            'status_event' => 'Disetujui',
            'catatan_moderasi' => null,
        ]);

        return back()->with('success', "Event '{$event->judul}' berhasil disetujui.");
    }

    public function rejectEvent(Request $request, Event $event): RedirectResponse
    {
        $event->update([
            'status_event' => 'Ditolak',
            'catatan_moderasi' => $request->input('catatan_moderasi', 'Tidak memenuhi ketentuan.'),
        ]);

        return back()->with('success', "Event '{$event->judul}' ditolak.");
    }

    public function users(Request $request): View
    {
        $pendingOrganizers = User::where('organizer_request_status', 'pending')->latest()->get();

        $search = trim((string) $request->query('q', ''));
        $role = $request->query('role');
        $status = $request->query('status');

        $users = User::query()
            ->when($role, fn ($q) => $q->where('role_pengguna', $role))
            ->when($status, fn ($q) => $q->where('status_akun', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $roleCounts = [
            'all' => User::count(),
            'Customer' => User::where('role_pengguna', 'Customer')->count(),
            'Organizer' => User::where('role_pengguna', 'Organizer')->count(),
            'Admin' => User::where('role_pengguna', 'Admin')->count(),
        ];

        return view('Admin.KelolaPenggunaAdmin', compact('users', 'pendingOrganizers', 'roleCounts', 'search', 'role', 'status'));
    }

    public function approveOrganizer(User $user): RedirectResponse
    {
        $user->update([
            'role_pengguna' => 'Organizer',
            'organizer_request_status' => 'approved',
        ]);

        return back()->with('success', "{$user->name} telah disetujui menjadi Organizer.");
    }

    public function rejectOrganizer(User $user): RedirectResponse
    {
        $user->update([
            'organizer_request_status' => 'rejected',
        ]);

        return back()->with('success', "Pengajuan Organizer dari {$user->name} ditolak.");
    }

    public function createUser(): View
    {
        return view('Admin.TambahPenggunaAdmin');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
            'role_pengguna' => ['required', 'in:Customer,Organizer,Admin'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
            'password' => $validated['password'],
            'role_pengguna' => $validated['role_pengguna'],
            'status_akun' => 'Aktif',
            'organizer_request_status' => $validated['role_pengguna'] === 'Organizer' ? 'approved' : 'none',
        ]);

        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function editUser(?User $user = null): View
    {
        $user = $user ?? User::firstOrFail();

        return view('Admin.EditPenggunaByAdmin', compact('user'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'role_pengguna' => ['required', 'in:Customer,Organizer,Admin'],
            'status_akun' => ['required', 'in:Aktif,Nonaktif'],
        ]);

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function transactions(Request $request): View
    {
        Order::expireOverdueOrders();

        $status = $request->query('status');
        $eventId = $request->query('event_id');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::with(['user', 'event', 'category', 'tickets'])
            ->when($status === 'Menunggu Konfirmasi', fn ($q) => $q->where('status_pembayaran', 'Belum Bayar')->whereNotNull('payment_submitted_at'))
            ->when($status && $status !== 'Menunggu Konfirmasi', fn ($q) => $q->where('status_pembayaran', $status))
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('order_number', 'like', "%{$search}%")
                        ->orWhere('nama_pemesan', 'like', "%{$search}%")
                        ->orWhere('email_pemesan', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $groupedOrders = $orders->groupBy('event_id');
        $eventsList = Event::orderBy('judul')->get();

        return view('Admin.PantauTransaksiAdmin', compact('orders', 'groupedOrders', 'eventsList', 'status', 'eventId', 'search'));
    }

    public function confirmPayment(Order $order): RedirectResponse
    {
        if ($order->status_pembayaran === 'Sudah Bayar') {
            return back()->with('success', "Order {$order->order_number} sudah lunas sebelumnya.");
        }

        if ($order->status_pembayaran !== 'Belum Bayar') {
            return back()->with('error', 'Hanya pesanan Belum Bayar yang dapat dikonfirmasi.');
        }

        try {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::lockForUpdate()->findOrFail($order->id);
                if ($lockedOrder->status_pembayaran !== 'Belum Bayar') {
                    return;
                }

                $category = TicketCategory::lockForUpdate()->findOrFail($lockedOrder->ticket_category_id);
                if ($category->sisaKuota() < $lockedOrder->quantity) {
                    throw new \RuntimeException('Kuota tiket tidak mencukupi untuk mengonfirmasi order ini.');
                }

                $category->increment('terjual', $lockedOrder->quantity);
                if ($category->sisaKuota() <= 0) {
                    $category->update(['status_kategori' => 'Habis']);
                }

                $lockedOrder->update([
                    'status_pembayaran' => 'Sudah Bayar',
                    'paid_at' => now(),
                ]);

                for ($i = 0; $i < $lockedOrder->quantity; $i++) {
                    Ticket::create([
                        'order_id' => $lockedOrder->id,
                        'kode_tiket' => strtoupper(Str::random(3) . '-' . Str::random(3) . '-' . Str::random(3)),
                        'status_tiket' => 'Aktif',
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pembayaran order {$order->order_number} berhasil dikonfirmasi. E-Tiket customer telah aktif.");
    }

    public function rejectPayment(Order $order): RedirectResponse
    {
        if ($order->status_pembayaran !== 'Belum Bayar') {
            return back()->with('error', 'Hanya pesanan Belum Bayar yang dapat dibatalkan.');
        }

        if ($order->kode_promo) {
            Promo::where('kode', $order->kode_promo)
                ->where('terpakai', '>', 0)
                ->decrement('terpakai');
        }

        $order->update(['status_pembayaran' => 'Dibatalkan']);

        return back()->with('success', "Pesanan {$order->order_number} dibatalkan.");
    }

    public function approveRefund(Order $order): RedirectResponse
    {
        if ($order->status_pembayaran !== 'Menunggu Refund') {
            return back()->with('error', 'Pesanan ini tidak dalam status Menunggu Refund.');
        }

        DB::transaction(function () use ($order) {
            $category = TicketCategory::lockForUpdate()->find($order->ticket_category_id);
            if ($category) {
                $newSold = max(0, $category->terjual - $order->quantity);
                $category->update([
                    'terjual' => $newSold,
                    'status_kategori' => $category->kuota > $newSold ? 'Tersedia' : $category->status_kategori,
                ]);
            }

            $order->tickets()->update(['status_tiket' => 'Dibatalkan']);
            $order->update([
                'status_pembayaran' => 'Direfund',
                'refund_processed_at' => now(),
            ]);
        });

        $dest = $order->refund_method ? " Dana dikembalikan ke {$order->refund_method} ({$order->refund_account})." : '';
        return back()->with('success', "Refund untuk order {$order->order_number} disetujui dan kuota tiket telah dikembalikan.{$dest}");
    }

    public function rejectRefund(Order $order): RedirectResponse
    {
        if ($order->status_pembayaran !== 'Menunggu Refund') {
            return back()->with('error', 'Pesanan ini tidak dalam status Menunggu Refund.');
        }

        $order->update([
            'status_pembayaran' => 'Sudah Bayar',
            'refund_processed_at' => now(),
        ]);

        return back()->with('success', "Pengajuan refund untuk order {$order->order_number} ditolak. Tiket kembali aktif.");
    }

    public function promos(): View
    {
        $promos = Promo::latest()->get();
        return view('Admin.KelolaPromoAdmin', compact('promos'));
    }

    public function storePromo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:promos,kode'],
            'deskripsi' => ['required', 'string', 'max:255'],
            'tipe_diskon' => ['required', 'in:persen,nominal'],
            'nilai_diskon' => ['required', 'integer', 'min:1'],
            'kuota' => ['required', 'integer', 'min:1'],
            'berlaku_sampai' => ['nullable', 'date'],
        ]);

        if ($validated['tipe_diskon'] === 'persen' && $validated['nilai_diskon'] > 100) {
            return back()->withErrors(['nilai_diskon' => 'Diskon persen maksimal 100%.'])->withInput();
        }

        Promo::create([
            'kode' => strtoupper(trim($validated['kode'])),
            'deskripsi' => $validated['deskripsi'],
            'tipe_diskon' => $validated['tipe_diskon'],
            'nilai_diskon' => $validated['nilai_diskon'],
            'kuota' => $validated['kuota'],
            'terpakai' => 0,
            'berlaku_sampai' => $validated['berlaku_sampai'] ?? null,
            'aktif' => true,
        ]);

        return back()->with('success', 'Kode promo berhasil ditambahkan.');
    }

    public function togglePromo(Promo $promo): RedirectResponse
    {
        $promo->update(['aktif' => ! $promo->aktif]);
        return back()->with('success', "Status promo {$promo->kode} diperbarui.");
    }

    public function deletePromo(Promo $promo): RedirectResponse
    {
        $promo->delete();
        return back()->with('success', 'Kode promo berhasil dihapus.');
    }
}
