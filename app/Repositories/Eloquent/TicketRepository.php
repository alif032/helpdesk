<?php

namespace App\Repositories\Eloquent;

use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\Subcategory;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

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
        return Ticket::with(['user', 'opd', 'team', 'subcategory', 'technician', 'histories.user'])->findOrFail($id);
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
                Ticket::STATUS_WAITING_CONFIRMATION => 'Menunggu Konfirmasi Client',
                Ticket::STATUS_SELESAI => 'Laporan Telah Selesai Dikerjakan',
                default => $status,
            },
            'note' => $note,
            'image' => $image,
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

            // Jika Client: Ambil OPD dari Profil. Jika Helpdesk: Ambil dari input pilihan OPD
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
            ]);

            $this->logStatusChange($ticket->id, Ticket::STATUS_BARU, "Laporan dibuat melalui $source.");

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
        $ticket = Ticket::findOrFail($id);
        $ticket->update(['status' => 'Selesai']); // Pastikan 'Selesai' huruf besar/kecilnya sama dengan Database

        // Simpan history
        return TicketHistory::create([
            'ticket_id' => $id,
            'user_id' => auth()->id(),
            'status' => 'Selesai',
            'note' => 'Tiket telah dikonfirmasi selesai oleh pelapor.'
        ]);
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

    /** Katim validasi tiket, set prioritas, dan kirim ke antrean teknisi */
    public function validateAndAssign($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $ticket = $this->getById($id);
            $ticket->update([
                'priority' => $data['priority'],
                'team_id' => $data['team_id'],
                'status' => Ticket::STATUS_PROSES,
                'technician_id' => null
            ]);

            $this->logStatusChange($id, Ticket::STATUS_PROSES, $data['note'] ?? "Laporan divalidasi oleh Katim.");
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
        // Lebih bersih dan tidak merah lagi
        return Ticket::where('team_id', $teamId)
            ->where('status', 'Selesai')
            ->latest()
            ->get();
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
        $ticket = Ticket::findOrFail($id);

        // Gunakan konstanta agar MATCH di logStatusChange berhasil
        $statusMenunggu = Ticket::STATUS_WAITING_CONFIRMATION;

        $ticket->update([
            'status' => $statusMenunggu,
            'attachment' => $data['image'] ?? $ticket->attachment,
            'repair_note' => $data['repair_note'] ?? null,
            'completed_at' => now(),
        ]);

        // Kirim image ke logStatusChange jika ingin bukti tampil di timeline
        $this->logStatusChange($id, $statusMenunggu, $data['repair_note'], $data['image'] ?? null);

        return $ticket;
    }

    public function getCompletedTicketsByUser($userId)
    {
        // Langsung panggil Class Ticket-nya, tidak perlu pakai $this->model
        return Ticket::where('technician_id', $userId)
            ->where('status', 'Selesai')
            ->latest()
            ->get();
    }

    // --- ADMIN / MONITORING ---

    /** Monitoring seluruh tiket di sistem (Super Admin) */
    public function getAllTickets()
    {
        return $this->ticket->with(['user', 'opd', 'subcategory', 'team', 'technician'])->latest()->get();
    }

    /** Pencarian dan filter tiket berdasarkan parameter tertentu */
    public function getFilteredTickets($filters)
    {
        return $this->ticket->query()
            ->with(['user', 'opd', 'subcategory', 'team', 'technician', 'histories.user'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_tiket', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn($q, $s) => $q->where('status', $s))
            ->when($filters['priority'] ?? null, fn($q, $p) => $q->where('priority', $p))
            ->when($filters['opd_id'] ?? null, fn($q, $o) => $q->where('opd_id', $o))
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    /** Menghapus tiket (Soft Delete) */
    public function delete($id)
    {
        return $this->getById($id)->delete();
    }

    /** Mengembalikan tiket yang dihapus */
    public function restore($id)
    {
        return $this->ticket->withTrashed()->findOrFail($id)->restore();
    }

    /** Update data dasar tiket */
    public function update($id, array $data)
    {
        $ticket = $this->getById($id);
        $ticket->update($data);
        return $ticket;
    }

    /** Mengambil tiket prioritas tinggi untuk widget perhatian khusus */
    public function getUrgentTickets($perPage = 5)
    {
        return $this->ticket->with(['user', 'team', 'opd'])
            ->where('priority', 'high')
            ->where('status', '!=', Ticket::STATUS_SELESAI)
            ->latest()
            ->paginate($perPage);
    }

    /** Mengambil data jumlah tiket bulanan untuk Grafik/Chart */
    public function getMonthlyStats()
    {
        return $this->ticket->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }
}