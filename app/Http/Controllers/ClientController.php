<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\User;
use App\Services\ClientService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Gate;

class ClientController extends Controller
{
    //
    use AuthorizesRequests;

    protected $clientService;

    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    public function index()
    {
        // $this->authorize('view', Client::class);
        abort_if(! Gate::any(['client_read', 'client_all']), 403);

        $permissions = $this->clientService->getPermissionData();
        $clients = $this->clientService->getClientData();

        $totalClientCount = $this->clientService->totalClientCountData();

        $activeClientCount = $this->clientService->activeClientCountData();

        $inactiveClientCount = $this->clientService->inactiveClientCountData();

        return view('Projects.client-management', compact('permissions', 'clients', 'totalClientCount', 'activeClientCount', 'inactiveClientCount'));
    }

    public function store(StoreClientRequest $request)
    {
        // $this->authorize('create', Client::class);
        abort_if(! Gate::any(['client_create', 'client_all']), 403);

        $this->clientService->storeClientdata($request->validated(), $request->file('avatar'));

        return to_route('clients.index')->with('success', 'client data added successfully');
    }

    public function update(UpdateClientRequest $request, User $client)
    {
        abort_if(! Gate::any(['client_update', 'client_all']), 403);
        //    $this->authorize('update', Client::class);

        $this->clientService->updateClientData($client, $request->validated(), $request->file('avatar'));

        return redirect()->back()->with('success', 'Client details updated successfully');
    }

    public function destroy(User $client)
    {
        //  $this->authorize('delete', Client::class);
        abort_if(! Gate::any(['client_delete', 'client_all']), 403);

        $this->clientService->destroyClientData($client);

        return redirect()->back()->with('success', 'Client details deleted successfully');

    }
}
