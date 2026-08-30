<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface ClientRepositoryInterface
{
    //
    public function clients();

    public function getPermissions();

    public function storeClient(array $data);

    public function find(int $id);

    public function updateClient(User $user, array $data);

    public function destroyClient(User $user);

    public function totalClients();

    public function activeClients();

    public function inactiveClients();
}
