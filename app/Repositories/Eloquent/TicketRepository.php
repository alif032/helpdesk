<?php

namespace App\Repositories\Eloquent;

use Carbon\Carbon;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\Subcategory;
use App\Models\Sla;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class TicketRepository implements TicketRepositoryInterface
{
    protected $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    // --- GLOBAL ---

    /** Mengambil detail tiket beserta semua relasinya */
    public function getById($id)
    {
        return $this->ticket->with([
            'user',
            'opd',
            'subcategory',
            'team',
            'technician',
            'histories.user'
        ])->findOrFail($id);
    }

    /** Mengambil riwayat status tiket untuk timeline (Progres Pengerjaan) */
    public function getTicketProgress($id)
    {
        return TicketHistory::with('user')
            ->where('ticket_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /** Menghitung statistik tiket berdasarkan role user untuk Dashboard */
    public function getStatsByRole($role, $user)
    {
        $query = $this->ticket->query();

        if ($user->can('ticket.view.all')) {
            // Admin: Akses Global
        } elseif ($user->can('ticket.handle.team')) {
            // Katim & Teknisi: Filter berdasarkan Tim mereka
            $query->where('team_id', $user->team_id);
        } elseif ($user->can('ticket.view.own')) {
            if ($role === 'Client') {
                // Client: Filter berdasarkan instansi (OPD)
                $query->where('opd_id', $user->opd_id);
            } else {
                // Helpdesk: Filter berdasarkan tiket yang dibuat sendiri
                $query->where('user_id', $user->id);
            }
        }

        return [
            'total' => (clone $query)->count(),
            'baru' => (clone $query)->where('status', Ticket::STATUS_BARU)->count(),
            'proses' => (clone $query)->where('status', Ticket::STATUS_PROSES)->count(),
            'pending' => (clone $query)->where('status', Ticket::STATUS_PENDING)->count(),
            'selesai' => (clone $query)->where('status', Ticket::STATUS_SELESAI)->count(),
        ];
    }

    /** Mencatat setiap perubahan status tiket ke tabel history */
    public function logStatusChange($ticketId, $status, $note = null, $image = null)
    {
        return TicketHistory::create([
            'ticket_id' => $ticketId,
            'user_id' => auth()->id(),
            'status' => $status,
            'status_label' => match ($status) {
                Ticket::STATUS_BARU => 'Laporan Terkirim',
                Ticket::STATUS_PROSES => 'Laporan Diteruskan ke Tim Teknisi',
                Ticket::STATUS_PENDING => 'Laporan Ditunda (Pending)',
                Ticket::STATUS_WAITING_CONFIRMATION => 'Pekerjaan Selesai - Menunggu Konfirmasi',
                Ticket::STATUS_SELESAI => 'Laporan Telah Selesai Dikerjakan',
                'Overdue' => 'Tiket Melewati Batas Waktu Penyelesaian',
                default => $status,
            },
            'note' => $note,
            // REVISI: Pastikan hanya menyimpan path string-nya saja jika yang dikirim adalah object file
            'image' => is_object($image) ? $image->store('tickets/proofs', 'public') : $image,
        ]);
    }

    // --- PELAPOR (CLIENT & HELPDESK) ---

    /** Membuat tiket baru (Source: Client/Helpdesk) */
    public function create(array $data, $source)
    {
        return DB::transaction(function () use ($data, $source) {
            $user = auth()->user();
            $sub = Subcategory::findOrFail($data['subcategory_id']);
            $ticketNumber = 'TK-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            $opdId = ($source === 'Client') ? $user->opd_id : ($data['opd_id'] ?? null);

            $ticket = $this->ticket->create([
                'no_tiket' => $ticketNumber,
                'user_id' => $user->id,
                'opd_id' => $opdId,
                'subcategory_id' => $sub->id,
                'team_id' => $sub->team_id,
                'title' => $data['title'],
                'description' => $data['description'],
                'attachment' => $data['attachment'] ?? null,
                'source' => $source,
                'status' => Ticket::STATUS_BARU,
                'priority' => 'low',
                'deadline' => null,
            ]);

            $this->logStatusChange($ticket->id, Ticket::STATUS_BARU, "Laporan dibuat melalui $source.", $ticket->attachment);
            return $ticket;
        });
    }

    /** Mengambil daftar tiket yang dibuat oleh user login */
    public function getMyTickets($userId)
    {
        return $this->ticket->where('user_id', $userId)
            ->with(['team', 'subcategory', 'opd'])
            ->latest()
            ->get();
    }

    /** Konfirmasi penyelesaian tiket oleh Client */
    public function confirmByClient($id)
    {
        return DB::transaction(function () use ($id) {
            $ticket = $this->ticket->findOrFail($id);
            $ticket->update(['status' => Ticket::STATUS_SELESAI]);

            $this->logStatusChange($id, Ticket::STATUS_SELESAI, "Tiket telah dikonfirmasi selesai oleh pelapor.");
            return $ticket;
        });
    }

    // --- KATIM (TEAM LEADER) ---

    /** Mengambil tiket yang masuk ke Tim Katim tersebut */
    public function getTicketsByTeam($teamId)
    {
        return $this->ticket->where('team_id', $teamId)
            ->with(['user', 'subcategory', 'opd'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // Katim memvalidasi, set prioritas, dan menghitung deadline otomatis sesuai SLA
    public function validateAndAssign($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $ticket = $this->getById($id);

            // Ambil aturan SLA oleh Katim
            $sla = Sla::where('priority', $data['priority'])->first();
            $deadline = null;
            
            if ($sla) {
                // Tips: Jika di DB disimpan dalam menit, /60 sudah benar untuk addHours
                // Atau langsung saja: addMinutes($sla->resolution_time)
                $hours = $sla->resolution_time / 60;
                $deadline = Carbon::now()->addHours($hours);
            }

            // Update tiket (SLA Mulai Berdetak)
            $ticket->update([
                'priority' => $data['priority'],
                'team_id' => $data['team_id'] ?? $ticket->team_id,
                'status' => Ticket::STATUS_PROSES,
                'technician_id' => null,
                'deadline' => $deadline
            ]);

            // Log Status (Dipisahkan antara info internal & tampilan client)
            $logMessage = $data['note'] ?? "Tiket telah divalidasi dan sedang dalam penanganan tim teknis.";
            
            // Simpan log yang aman dilihat Client
            $this->logStatusChange($id, Ticket::STATUS_PROSES, $logMessage);

            return $ticket;
        });
    }

    /** Katim mengeset status tiket menjadi Pending (tertunda) */
    public function setPending($id, $reason)
    {
        return DB::transaction(function () use ($id, $reason) {
            $ticket = $this->getById($id);
            $ticket->update(['status' => Ticket::STATUS_PENDING]);

            $this->logStatusChange($id, Ticket::STATUS_PENDING, "Tiket di-pending: " . $reason);
            return $ticket;
        });
    }

    /** Mengalihkan tiket ke tim teknis lain jika salah kategori */
    public function forwardToOtherTeam($id, $newTeamId, $reason)
    {
        return DB::transaction(function () use ($id, $newTeamId, $reason) {
            $ticket = $this->getById($id);
            $ticket->update([
                'team_id' => $newTeamId,
                'technician_id' => null,
                'status' => Ticket::STATUS_BARU,
                'priority' => 'low'
            ]);

            $this->logStatusChange($id, Ticket::STATUS_BARU, "Dialihkan ke tim lain: " . $reason);
            return $ticket;
        });
    }

    public function getHistoryByTeam($teamId)
    {
        return $this->ticket->where('team_id', $teamId)
            ->where('status', Ticket::STATUS_SELESAI)
            ->with(['user', 'technician', 'subcategory'])
            ->latest()
            ->get();
    }

    public function delegateToTechnician($id, $technicianId, $priority, $note)
    {
        $ticket = Ticket::findOrFail($id);

        // 1. Update data utama tiket
        $ticket->update([
            'technician_id' => $technicianId, // Mengunci ke teknisi tertentu
            'status' => 'Proses',      // Langsung berubah ke status pengerjaan
            'priority' => $priority,     // Prioritas dari Katim
        ]);

        // 2. Catat ke dalam History (Timeline)
        // Pastikan kamu punya relasi 'histories' di model Ticket atau gunakan fungsi log yang sudah ada
        $this->logStatusChange(
            $id,
            'Proses',
            "Tiket didelegasikan oleh Katim kepada teknisi: " . User::find($technicianId)->name . ". Catatan: " . ($note ?? '-')
        );

        return $ticket;
    }

    // --- TEKNISI ---

    /** Mengambil tiket tim yang sudah divalidasi tapi belum diklaim teknisi */
    public function getAvailableTasks($teamId)
    {
        return $this->ticket->where('team_id', $teamId)
            ->whereNull('technician_id')
            ->where('status', Ticket::STATUS_PROSES)
            ->with(['user', 'subcategory', 'opd'])
            ->latest()
            ->get();
    }

    /** Mengambil tiket yang sedang dikerjakan oleh teknisi login */
    public function getMyWorkInProgress($userId)
    {
        return $this->ticket->where('technician_id', $userId)
            ->where('status', Ticket::STATUS_PROSES)
            ->with(['user', 'subcategory', 'opd'])
            ->latest()
            ->get();
    }

    /** Teknisi mengambil tiket (Locking) untuk dikerjakan */
    public function claimTicket($id)
    {
        return DB::transaction(function () use ($id) {
            $ticket = $this->ticket->lockForUpdate()->findOrFail($id);

            if ($ticket->technician_id !== null) {
                throw new \Exception("Tiket ini sudah diklaim oleh teknisi lain.");
            }

            $ticket->update([
                'technician_id' => auth()->id(),
                'status' => Ticket::STATUS_PROSES
            ]);

            $this->logStatusChange($id, Ticket::STATUS_PROSES, "Tiket diklaim oleh teknisi: " . auth()->user()->name);
            return $ticket;
        });
    }

    /** Teknisi menyelesaikan pekerjaan dengan bukti gambar */
    public function completeWork($id, array $data)
    {
        $ticket = $this->ticket->findOrFail($id);
        $statusMenunggu = Ticket::STATUS_WAITING_CONFIRMATION;

        // UPDATE TIKET (Tanpa menimpa kolom 'attachment')
        $ticket->update([
            'status' => $statusMenunggu,
            // 'attachment' dihapus dari sini agar foto pelapor tetap ada
            'repair_note' => $data['repair_note'] ?? null,
            'completed_at' => Carbon::now(),
        ]);

        // SIMPAN FOTO TEKNISI KE LOG/TIMELINE
        // Pastikan fungsi logStatusChange kamu menerima parameter image ke-4
        $this->logStatusChange(
            $id,
            $statusMenunggu,
            "Pekerjaan Selesai: " . ($data['repair_note'] ?? '-'),
            $data['image'] ?? null // Foto teknisi disimpan di tabel log_histories
        );

        return $ticket;
    }

    public function getCompletedTicketsByUser($userId)
    {
        return $this->ticket->where('technician_id', $userId)
            ->where('status', Ticket::STATUS_SELESAI)
            ->latest()
            ->get();
    }

    // --- ADMIN & MONITORING ---

    /** Monitoring seluruh tiket di sistem (Super Admin) */
    public function getAllTickets()
    {
        return $this->ticket->with(['user', 'opd', 'subcategory', 'team', 'technician'])
            ->latest()
            ->get();
    }

    /** Pencarian dan filter tiket berdasarkan parameter tertentu */
    public function getFilteredTickets($filters)
    {
        return $this->ticket->query()
            ->with(['user.opd', 'subcategory.team', 'technician', 'histories.user'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    // 1. Cari berdasarkan No Tiket
                    $q->where('no_tiket', 'like', "%{$search}%")
                    // 2. Cari berdasarkan Judul/Title
                    ->orWhere('title', 'like', "%{$search}%")
                    // 3. Cari berdasarkan Status
                    ->orWhere('status', 'like', "%{$search}%")
                    // 4. Cari berdasarkan Priority
                    ->orWhere('priority', 'like', "%{$search}%")
                    // 5. Cari berdasarkan Nama OPD (lewat relasi user ke opd)
                    ->orWhereHas('user.opd', function ($qOpd) use ($search) {
                        $qOpd->where('name', 'like', "%{$search}%");
                    });
                });
            })
            // Filter dropdown tetap bekerja seperti biasa
            ->when($filters['status'] ?? null, fn($q, $s) => $q->where('status', $s))
            
            // PERBAIKAN DI SINI: Mencegah tiket status 'Baru' ikut keluar saat filter priority diklik
            ->when($filters['priority'] ?? null, function ($q, $p) {
                return $q->where('priority', $p)
                         ->where('status', '!=', Ticket::STATUS_BARU);
            })
            
            ->when($filters['opd_id'] ?? null, fn($q, $o) => $q->where('opd_id', $o))
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }
    public function getUrgentTickets($perPage = 5)
    {
        return $this->ticket->with(['user', 'team', 'opd'])
            ->where('priority', 'high')
            ->where('status', '!=', Ticket::STATUS_SELESAI)
            ->latest()
            ->paginate($perPage);
    }

    public function delete($id)
    {
        return $this->getById($id)->delete();
    }

    public function restore($id)
    {
        return $this->ticket->withTrashed()->findOrFail($id)->restore();
    }

    public function update($id, array $data)
    {
        $ticket = $this->getById($id);
        $ticket->update($data);
        return $ticket;
    }

    public function getMonthlyStats()
    {
        return $this->ticket->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    // --- FUNGSI SLA (LOGIKA & AUTO-CLOSE) ---

    /** Memeriksa apakah tiket telah melewati waktu tenggat (Overdue) */
    public function checkOverdueTickets()
    {
        $count = 0;

        // Menggunakan chunk untuk mencegah memori penuh pada data besar
        $this->ticket->where('status', '!=', Ticket::STATUS_SELESAI)
            ->whereNotNull('deadline')
            ->where('deadline', '<', Carbon::now())
            ->chunk(100, function ($overdueTickets) use (&$count) {
                foreach ($overdueTickets as $ticket) {
                    /** @var \App\Models\Ticket $ticket */
                    $ticket->update(['status' => Ticket::STATUS_OVERDUE]);
                    $this->logStatusChange(
                        $ticket->id,
                        Ticket::STATUS_OVERDUE,
                        "Tiket melewati batas waktu penyelesaian (SLA Breach)."
                    );
                    $count++;
                }
            });

        return $count;
    }

    /** Menutup tiket secara otomatis jika client tidak konfirmasi setelah 1x24 Jam */
    public function autoCloseTickets()
    {
        // Menggunakan konstanta dari Model Ticket
        $tickets = $this->ticket->where('status', Ticket::STATUS_WAITING_CONFIRMATION)
            ->where('updated_at', '<', Carbon::now()->subDay())
            ->get();

        foreach ($tickets as $ticket) {
            /** @var \App\Models\Ticket $ticket */
            $ticket->update([
                'status' => Ticket::STATUS_SELESAI,
                'completed_at' => Carbon::now()
            ]);

            $this->logStatusChange(
                $ticket->id,
                Ticket::STATUS_SELESAI,
                "Ditutup otomatis oleh sistem karena melebihi batas waktu konfirmasi 1x24 jam."
            );
        }

        return $tickets->count();
    }
}