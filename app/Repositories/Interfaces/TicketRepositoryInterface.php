<?php

namespace App\Repositories\Interfaces;

interface TicketRepositoryInterface
{
    // --- GLOBAL ---
    public function getById($id);
    public function getTicketProgress($id);
    public function getStatsByRole($role, $user);
    public function logStatusChange($ticketId, $status, $note = null, $image = null);

    // --- PELAPOR (CLIENT & HELPDESK) ---
    public function create(array $data, $source);
    public function getMyTickets($userId, array $filters = []);
    public function confirmByClient($id);
    public function updateAttachment($id, $path);

    // --- KATIM (TEAM LEADER) ---
    public function getTicketsByTeam($teamId, array $filters = []);
    public function getHistoryByTeam($teamId, array $filters = []);
    public function validateAndAssign($id, array $data);
    public function setPending($id, $reason);
    public function forwardToOtherTeam($id, $newTeamId, $reason);
    public function delegateToTechnician($id, $technicianId, $priority, $note);

    // --- TEKNISI ---
    public function getAvailableTasks($teamId);
    public function getMyWorkInProgress($userId);
    public function claimTicket($id);
    public function completeWork($id, array $data);
    public function getCompletedTicketsByUser($userId);
    public function getMyWaitingConfirmationTasks($userId);
    public function handoverTicket($id, array $data);

    // --- ADMIN & MONITORING ---
    public function getAllTickets();
    public function getFilteredTickets($filters);
    public function getUrgentTickets($perPage = 5);
    public function getMonthlyStats();
    public function delete($id);
    public function restore($id);
    public function update($id, array $data);

    // --- FUNGSI SLA (LOGIKA & AUTO-CLOSE) ---
    public function checkOverdueTickets();
}