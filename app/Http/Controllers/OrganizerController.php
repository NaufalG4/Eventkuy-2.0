<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrganizerController extends Controller
{
    public function dashboard(): View
    {
        $organizerId = Auth::id();
        $events = Event::with(['categories', 'orders' => fn ($q) => $q->where('status_pembayaran', 'Sudah Bayar')])
            ->where('organizer_id', $organizerId)
            ->latest()
            ->get();

        $totalTiket = $events->sum(fn ($e) => $e->categories->sum('terjual'));
        $totalKuota = $events->sum(fn ($e) => $e->categories->sum('kuota'));
        $totalPendapatan = $events->sum(fn ($e) => $e->orders->sum('total_harga'));

        $chartLabels = $events->pluck('judul')->values();
        $chartTiketTerjual = $events->map(fn ($e) => (int) $e->categories->sum('terjual'))->values();
        $chartPendapatan = $events->map(fn ($e) => (int) $e->orders->sum('total_harga'))->values();
        $sisaKuota = max(0, $totalKuota - $totalTiket);

        return view('Organizer.DashboardOrganizer', [
            'events' => $events,
            'totalEvents' => $events->count(),
            'totalTiket' => $totalTiket,
            'totalKuota' => $totalKuota,
            'sisaKuota' => $sisaKuota,
            'totalPendapatan' => $totalPendapatan,
            'chartLabels' => $chartLabels,
            'chartTiketTerjual' => $chartTiketTerjual,
            'chartPendapatan' => $chartPendapatan,
        ]);
    }

    public function events(): View
    {
        $events = Event::where('organizer_id', Auth::id())->latest()->get();

        return view('Organizer.KelolaEvent', compact('events'));
    }

    public function createEvent(): View
    {
        return view('Organizer.TambahEvent');
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori_event' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'venue' => ['required', 'string', 'max:255'],
            'tanggal_event' => ['required', 'date'],
            'waktu_mulai' => ['nullable', 'string', 'max:50'],
            'banner_url' => ['nullable', 'url', 'max:500'],
            'banner' => ['nullable', 'image', 'max:2048'],
            'status_event' => ['required', 'in:Draft,Menunggu Moderasi'],
        ]);

        $bannerPath = $validated['banner_url'] ?? null;
        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/banners'), $filename);
            $bannerPath = 'uploads/banners/' . $filename;
        }

        Event::create([
            'organizer_id' => Auth::id(),
            'judul' => $validated['judul'],
            'kategori_event' => $validated['kategori_event'],
            'deskripsi' => $validated['deskripsi'],
            'venue' => $validated['venue'],
            'tanggal_event' => $validated['tanggal_event'],
            'waktu_mulai' => $validated['waktu_mulai'] ?? '19:00 - 22:00 WIB',
            'banner' => $bannerPath,
            'status_event' => $validated['status_event'],
        ]);

        return redirect()->route('organizer.events')->with('success', 'Event berhasil dibuat.');
    }

    public function editEvent(?Event $event = null): View
    {
        $event = $event
            ? $event
            : Event::where('organizer_id', Auth::id())->firstOrFail();

        abort_if($event->organizer_id !== Auth::id(), 403);

        return view('Organizer.EditEvent', compact('event'));
    }

    public function updateEvent(Request $request, Event $event): RedirectResponse
    {
        abort_if($event->organizer_id !== Auth::id(), 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori_event' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'venue' => ['required', 'string', 'max:255'],
            'tanggal_event' => ['required', 'date'],
            'waktu_mulai' => ['nullable', 'string', 'max:50'],
            'banner' => ['nullable', 'image', 'max:2048'],
            'status_event' => ['required', 'in:Draft,Menunggu Moderasi'],
        ]);

        $bannerPath = $event->banner;
        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/banners'), $filename);
            $bannerPath = 'uploads/banners/' . $filename;
        }

        $event->update([
            'judul' => $validated['judul'],
            'kategori_event' => $validated['kategori_event'],
            'deskripsi' => $validated['deskripsi'],
            'venue' => $validated['venue'],
            'tanggal_event' => $validated['tanggal_event'],
            'waktu_mulai' => $validated['waktu_mulai'] ?? $event->waktu_mulai,
            'banner' => $bannerPath,
            'status_event' => $validated['status_event'],
        ]);

        return redirect()->route('organizer.events')->with('success', 'Event berhasil diperbarui.');
    }

    public function deleteEvent(Event $event): RedirectResponse
    {
        abort_if($event->organizer_id !== Auth::id(), 403);
        $event->delete();

        return redirect()->route('organizer.events')->with('success', 'Event berhasil dihapus.');
    }

    public function categories(Request $request): View
    {
        $events = Event::with('categories')->where('organizer_id', Auth::id())->get();
        $selectedEventId = $request->query('event_id');
        $categories = TicketCategory::with('event')
            ->whereIn('event_id', $events->pluck('id'))
            ->when($selectedEventId, fn ($q) => $q->where('event_id', $selectedEventId))
            ->get();

        return view('Organizer.KelolaKategori', compact('events', 'categories', 'selectedEventId'));
    }

    public function createCategory(): View
    {
        $events = Event::where('organizer_id', Auth::id())->get();

        return view('Organizer.TambahKategori', compact('events'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'nama_kategori' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi_benefit' => ['nullable', 'string'],
            'kuota' => ['required', 'integer', 'min:1'],
            'status_kategori' => ['required', 'in:Tersedia,Habis,Ditutup'],
        ]);

        $event = Event::findOrFail($validated['event_id']);
        abort_if($event->organizer_id !== Auth::id(), 403);

        TicketCategory::create($validated);

        return redirect()->route('organizer.categories')->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, TicketCategory $category): RedirectResponse
    {
        $category->load('event');
        abort_if($category->event->organizer_id !== Auth::id(), 403);

        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi_benefit' => ['nullable', 'string'],
            'kuota' => ['required', 'integer', 'min:' . max(1, (int) $category->terjual)],
            'status_kategori' => ['required', 'in:Tersedia,Habis,Ditutup'],
        ]);

        $category->update($validated);

        return redirect()->route('organizer.categories')->with('success', 'Kategori tiket berhasil diperbarui.');
    }

    public function deleteCategory(TicketCategory $category): RedirectResponse
    {
        $category->load('event');
        abort_if($category->event->organizer_id !== Auth::id(), 403);

        if ($category->terjual > 0 || $category->orders()->exists()) {
            return back()->with('error', 'Kategori yang sudah memiliki transaksi tidak dapat dihapus.');
        }

        $category->delete();

        return redirect()->route('organizer.categories')->with('success', 'Kategori tiket berhasil dihapus.');
    }

    public function quotas(): View
    {
        $categories = TicketCategory::with('event')
            ->whereHas('event', fn ($q) => $q->where('organizer_id', Auth::id()))
            ->get();

        return view('Organizer.LihatKuota', compact('categories'));
    }

    public function moderation(): View
    {
        $events = Event::where('organizer_id', Auth::id())->latest()->get();

        return view('Organizer.Moderasi', compact('events'));
    }

    public function participants(Request $request): View
    {
        $eventId = $request->query('event_id');
        $search = trim((string) $request->query('q', ''));

        $allEvents = Event::where('organizer_id', Auth::id())->orderBy('judul')->get();

        $events = Event::with([
            'categories',
            'orders' => function ($q) use ($search) {
                $q->where('status_pembayaran', 'Sudah Bayar')
                    ->with(['category', 'tickets'])
                    ->when($search !== '', function ($sub) use ($search) {
                        $sub->where(function ($w) use ($search) {
                            $w->where('nama_pemesan', 'like', "%{$search}%")
                                ->orWhere('email_pemesan', 'like', "%{$search}%")
                                ->orWhere('order_number', 'like', "%{$search}%")
                                ->orWhereHas('tickets', fn ($t) => $t->where('kode_tiket', 'like', "%{$search}%"));
                        });
                    })
                    ->latest();
            },
        ])
            ->where('organizer_id', Auth::id())
            ->when($eventId, fn ($q) => $q->where('id', $eventId))
            ->orderBy('tanggal_event')
            ->get();

        return view('Organizer.LihatPeserta', compact('events', 'allEvents', 'eventId', 'search'));
    }

    public function exportParticipants(Request $request): StreamedResponse
    {
        $eventId = $request->query('event_id');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::with(['event', 'category', 'tickets'])
            ->where('status_pembayaran', 'Sudah Bayar')
            ->whereHas('event', fn ($q) => $q->where('organizer_id', Auth::id()))
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->when($search !== '', function ($sub) use ($search) {
                $sub->where(function ($w) use ($search) {
                    $w->where('nama_pemesan', 'like', "%{$search}%")
                        ->orWhere('email_pemesan', 'like', "%{$search}%")
                        ->orWhere('order_number', 'like', "%{$search}%")
                        ->orWhereHas('tickets', fn ($t) => $t->where('kode_tiket', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->get();

        $filename = 'peserta-eventkuy-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "ï»¿");
            fputcsv($out, ['Event', 'Tanggal Event', 'Order No', 'Nama Peserta', 'Email', 'No HP', 'Kategori Tiket', 'Kode Tiket', 'Status Tiket']);

            foreach ($orders as $order) {
                foreach ($order->tickets as $ticket) {
                    fputcsv($out, [
                        $order->event->judul ?? '-',
                        $order->event?->tanggal_event?->format('Y-m-d') ?? '-',
                        $order->order_number,
                        $order->nama_pemesan,
                        $order->email_pemesan,
                        $order->no_hp_pemesan,
                        $order->category->nama_kategori ?? '-',
                        $ticket->kode_tiket,
                        $ticket->status_tiket,
                    ]);
                }
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function sales(): View
    {
        $events = Event::with(['categories', 'orders' => fn ($q) => $q->where('status_pembayaran', 'Sudah Bayar')])
            ->where('organizer_id', Auth::id())
            ->get();

        return view('Organizer.Penjualan', compact('events'));
    }

    public function salesDetail(?Event $event = null): View
    {
        $event = $event
            ? $event
            : Event::where('organizer_id', Auth::id())->firstOrFail();

        abort_if($event->organizer_id !== Auth::id(), 403);

        $orders = Order::with('category')
            ->where('event_id', $event->id)
            ->where('status_pembayaran', 'Sudah Bayar')
            ->latest()
            ->get();

        return view('Organizer.PenjualanEvent', compact('event', 'orders'));
    }

    public function validateTicketForm(): View
    {
        return view('Organizer.ValidasiTiket');
    }

    public function validateTicket(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'kode_tiket' => ['required', 'string'],
        ]);

        $kode = strtoupper(trim($validated['kode_tiket']));

        $ticket = Ticket::with(['order.event', 'order.category'])
            ->where('kode_tiket', $kode)
            ->whereHas('order.event', fn ($q) => $q->where('organizer_id', Auth::id()))
            ->first();

        if (! $ticket) {
            return back()->withErrors(['kode_tiket' => "Kode tiket '{$kode}' tidak ditemukan untuk event Anda."])->withInput();
        }

        if ($ticket->status_tiket === 'Dibatalkan') {
            return back()->withErrors(['kode_tiket' => "Tiket '{$kode}' sudah dibatalkan/direfund dan tidak berlaku."])->withInput();
        }

        $alreadyUsed = $ticket->status_tiket === 'Sudah Digunakan';
        if (! $alreadyUsed) {
            $ticket->update([
                'status_tiket' => 'Sudah Digunakan',
                'validated_at' => now(),
            ]);
        }

        return view('Organizer.HasilValidasi', [
            'ticket' => $ticket,
            'alreadyUsed' => $alreadyUsed,
        ]);
    }
}
