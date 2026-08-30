<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\ClientRepositoryInterface;

class ClientService
{
    /**
     * Create a new class instance.
     */
    protected $clientRepo;

    // for fileupload
    protected FileService $fileService;

    public function __construct(ClientRepositoryInterface $clientRepo, FileService $fileService)
    {
        $this->clientRepo = $clientRepo;
        $this->fileService = $fileService;
    }

    public function getClientData()
    {
        return $this->clientRepo->clients();
    }

    public function getPermissionData()
    {
        return $this->clientRepo->getPermissions();
    }

    public function storeClientData(array $data, $avatarFile)
    {
        $data['avatar_path'] = $this->fileService->upload($avatarFile, 'client_avatars');

        return $this->clientRepo->storeClient($data);
    }

    public function updateClientData(User $client, array $data, $avatarFile)
    {
        $data['avatar_path'] = $avatarFile
            ? $this->fileService->upload($avatarFile, 'client_avatars')
            : ($client->profile->avatar ?? null);

        return $this->clientRepo->updateClient($client, $data);
    }

    public function destroyClientData($user)
    {
        return $this->clientRepo->destroyClient($user);
    }

    public function totalClientCountData()
    {
        return $this->clientRepo->totalClients();
    }

    public function activeClientCountData()
    {
        return $this->clientRepo->activeClients();
    }

    public function inactiveClientCountData()
    {
        return $this->clientRepo->inactiveClients();
    }
}
