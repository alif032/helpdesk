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
use App\Models\SourceInformation;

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
            'histories.user',
            'source_information'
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
            'konfirmasi' => (clone $query)->where('status', Ticket::STATUS_WAITING_CONFIRMATION)->count(),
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

            // Logika penentuan OPD
            $opdId = ($source === 'Client') ? $user->opd_id : ($data['opd_id'] ?? null);

            if ($source === 'Client') {
                // Client: Otomatis cari ID 'Portal' di background
                $sourceInfo = SourceInformation::where('name', 'Portal')->first();
                $sourceInfoId = $sourceInfo->id;
            } else {
                // Helpdesk: Pakai ID yang dipilih dari dropdown (yang sudah difilter tadi)
                $sourceInfoId = $data['source_information_id'];
            }

            $ticket = $this->ticket->create([
                'no_tiket' => $ticketNumber,
                'user_id' => $user->id,
                'opd_id' => $opdId,
                'subcategory_id' => $sub->id,
                'team_id' => $sub->team_id,
                'source_information_id' => $sourceInfoId,
                'title' => $data['title'],
                'description' => $data['description'],
                'attachment' => $data['attachment'] ?? null,
                'source' => $source,
                'priority' => 'low',
                'status' => Ticket::STATUS_BARU,
                'deadline' => null,
            ]);

            $this->logStatusChange($ticket->id, Ticket::STATUS_BARU, "Laporan dibuat melalui $source.");

            return $ticket;
        });
    }

    /** Mengambil daftar tiket yang dibuat oleh user login */
    public function getMyTickets($userId, array $filters = [])
    {
        return $this->ticket->where('user_id', $userId)
            ->with(['team', 'subcategory', 'opd', 'source_information'])
            ->when(!empty($filters['search']), function ($query) use ($filters) {
                $query->where(function ($q) use ($filters) {
                    $q->where('title', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('no_tiket', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('description', 'like', '%' . $filters['search'] . '%');
                });
            })
            ->when(!empty($filters['status']), function ($query) use ($filters) {
                $query->where('status', $filters['status']);
            })
            ->latest()
            ->paginate(10) 
            ->withQueryString();
    }

    /** Konfirmasi penyelesaian tiket oleh Client */
    public function confirmByClient($id)
    {
        return DB::transaction(function () use ($id) {
            $ticket = $this->ticket->findOrFail($id);

            // Proteksi: Hanya tiket dari Client yang butuh konfirmasi manual
            if ($ticket->source !== 'Client') {
                return $ticket;
            }

            $ticket->update(['status' => Ticket::STATUS_SELESAI]);

            $this->logStatusChange($id, Ticket::STATUS_SELESAI, "Tiket dikonfirmasi selesai oleh pelapor.");
            return $ticket;
        });
    }

    /** Update attachment tiket oleh Client */
    public function updateAttachment($id, $path)
    {
        $ticket = $this->getById($id);
        return $ticket->update([
            'attachment' => $path
        ]);
    }

    // --- KATIM (TEAM LEADER) ---

    /** Mengambil tiket yang masuk ke Tim Katim tersebut */
    public function getTicketsByTeam($teamId, array $filters = [])
    {
        // Perbaikan: Gunakan konstanta Ticket::STATUS_SELESAI agar konsisten
        $query = $this->ticket->where('team_id', $teamId)
            ->where('status', '!=', Ticket::STATUS_SELESAI);

        // 1. Filter Pencarian No Tiket atau Judul Aduan
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('no_tiket', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('title', 'like', '%' . $filters['search'] . '%');
            });
        }

        // 2. Filter Berdasarkan Status Tiket (Dari Dropdown)
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // 3. Filter Berdasarkan Sumber Aduan (Helpdesk / Client)
        if (!empty($filters['source'])) {
            $query->where('source', $filters['source']);
        }

        return $query->with(['user', 'subcategory', 'opd', 'source_information'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /** * Mengambil riwayat tiket yang SUDAH SELESAI milik tim terkait (Mendukung Filter)
     */
    public function getHistoryByTeam($teamId, array $filters = [])
    {
        $query = $this->ticket->where('team_id', $teamId)
            ->where('status', Ticket::STATUS_SELESAI);

        // 1. Filter Pencarian di Halaman Histori
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('no_tiket', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('title', 'like', '%' . $filters['search'] . '%');
            });
        }

        // 2. Filter Sumber Aduan di Halaman Histori
        if (!empty($filters['source'])) {
            $query->where('source', $filters['source']);
        }

        return $query->with(['user', 'technician', 'subcategory', 'opd', 'source_information'])
            ->latest('updated_at') // Diurutkan berdasarkan waktu selesai terbaru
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

    /** * Delegasikan langsung tugas kepada teknisi spesifik di dalam tim 
     */
    public function delegateToTechnician($id, $technicianId, $priority, $note)
    {
        return DB::transaction(function () use ($id, $technicianId, $priority, $note) {
            $ticket = $this->ticket->findOrFail($id);
            $technician = User::findOrFail($technicianId);

            // 1. Cari SLA berdasarkan prioritas (Case Insensitive)
            $sla = Sla::whereRaw('LOWER(priority) = ?', [strtolower($priority)])->first();
            
            // 2. Hitung deadline jika SLA ditemukan, jika tidak, biarkan null
            $deadline = $sla ? now()->addMinutes($sla->resolution_time) : null;

            // 3. Update data tiket
            $ticket->update([
                'technician_id' => $technician->id,
                'status'        => Ticket::STATUS_PROSES,
                'priority'      => $priority,
                'deadline'      => $deadline, // Ini akan terisi (atau null jika SLA tidak ditemukan)
            ]);

            $this->logStatusChange(
                $id,
                Ticket::STATUS_PROSES,
                "Tiket didelegasikan langsung oleh Katim kepada: " . $technician->name . ". Catatan: " . ($note ?? '-')
            );

            return $ticket;
        });
    }

    // --- TEKNISI ---

    /** Mengambil tiket tim yang sudah divalidasi tapi belum diklaim teknisi */
    public function getAvailableTasks($teamId)
    {
        return $this->ticket->where('team_id', $teamId)
            ->whereNull('technician_id')
            ->where('status', Ticket::STATUS_PROSES)
            ->with(['user', 'subcategory', 'opd', 'source_information'])
            ->latest()
            ->get();
    }

    /** Mengambil tiket yang sedang dikerjakan oleh teknisi login */
    public function getMyWorkInProgress($userId)
    {
        return $this->ticket->where('technician_id', $userId)
            ->where('status', Ticket::STATUS_PROSES)
            ->with(['user', 'subcategory', 'opd', 'source_information'])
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

        // --- TAMBAHKAN LOGIKA SLA DI SINI ---
        // Kita ambil SLA berdasarkan prioritas yang sudah ada di tiket
        $sla = Sla::where('priority', $ticket->priority)->first();
        $deadline = $sla ? now()->addMinutes($sla->resolution_time) : null;
        // ------------------------------------

        $ticket->update([
            'technician_id' => auth()->id(),
            'status'        => Ticket::STATUS_PROSES,
            'deadline'      => $deadline, // <--- SLA mulai berjalan saat diklaim
        ]);

        $this->logStatusChange($id, Ticket::STATUS_PROSES, "Tiket diklaim oleh teknisi: " . auth()->user()->name);
        return $ticket;
    });
}

    /** Teknisi menyelesaikan pekerjaan dengan bukti gambar */
    public function completeWork($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $ticket = $this->ticket->findOrFail($id);

            // Tentukan status berdasarkan sumber tiket
            // Jika dari Helpdesk (manual), langsung SELESAI
            // Jika dari Client (portal), masuk ke MENUNGGU KONFIRMASI
            $finalStatus = ($ticket->source === 'Helpdesk')
                ? Ticket::STATUS_SELESAI
                : Ticket::STATUS_WAITING_CONFIRMATION;

            $ticket->update([
                'status' => $finalStatus,
                'repair_note' => $data['repair_note'] ?? null,
                'completed_at' => now(),
            ]);

            $message = ($finalStatus === Ticket::STATUS_SELESAI)
                ? "Pekerjaan selesai. Tiket otomatis ditutup (Input Manual)."
                : "Pekerjaan selesai. Menunggu konfirmasi dari Client.";

            $this->logStatusChange(
                $id,
                $finalStatus,
                $message . " Catatan: " . ($data['repair_note'] ?? '-'),
                $data['image'] ?? null
            );

            return $ticket;
        });
    }

    public function getCompletedTicketsByUser($userId)
    {
        return $this->ticket->where('technician_id', $userId)
            ->where('status', Ticket::STATUS_SELESAI)
            // Tambahkan with agar data OPD dan Source muncul di tabel teknisi
            ->with(['user', 'subcategory', 'opd', 'source_information'])
            ->latest()
            ->get();
    }

    /** Mengambil tiket yang sudah dikerjakan teknisi namun menunggu konfirmasi dari client */
    public function getMyWaitingConfirmationTasks($userId)
    {
        return $this->ticket->where('technician_id', $userId)
            ->where('status', Ticket::STATUS_WAITING_CONFIRMATION)
            ->with(['user', 'subcategory', 'opd', 'source_information'])
            ->latest()
            ->get();
    }

    /**
     * Teknisi mengoper/melempar tiket ke teknisi lain dalam satu tim
     */
    public function handoverTicket($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $ticket = $this->ticket->findOrFail($id);
            $oldTechnicianName = auth()->user()->name;

            $newTechnician = User::findOrFail($data['new_technician_id']);

            // Update teknisi pemegang tiket baru
            $ticket->update([
                'technician_id' => $newTechnician->id,
                'status' => Ticket::STATUS_PROSES // Status tetap proses / berjalan
            ]);

            // Catat ke log timeline aktivitas agar pelapor & katim tahu tiketnya dioper
            $noteLog = "Tiket dioper oleh teknisi " . $oldTechnicianName . " kepada " . $newTechnician->name . ". Alasan/Catatan Progres: " . $data['reason'];

            $this->logStatusChange(
                $id,
                Ticket::STATUS_PROSES,
                $noteLog
            );

            return $ticket;
        });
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
    public function getStatistics()
    {
        // Menggunakan query langsung ke model Ticket untuk menghitung berdasarkan status
        return [
            'total' => \App\Models\Ticket::count(),
            'proses' => \App\Models\Ticket::where('status', \App\Models\Ticket::STATUS_PROSES)->count(),
            'selesai' => \App\Models\Ticket::where('status', \App\Models\Ticket::STATUS_SELESAI)->count(),
        ];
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
}