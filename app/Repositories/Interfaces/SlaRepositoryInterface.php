<?php

namespace App\Repositories\Interfaces;

interface SlaRepositoryInterface
{
    public function getAll();
    public function store(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function delegateToTeknisi($ticketId, $teknisiId, string $priority);
    public function assignToPool($ticketId, string $priority);
    public function transferTicket($ticketId, $newTeknisiId);
    public function findByPriority(string $priority);
    public function updateSettings(array $settings);
    public function handleAutoCloseTickets();
    public function assignPriorityByKatim($ticketId, string $priority);
    public function startSlaByTeknisi($ticketId);
}