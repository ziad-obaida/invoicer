<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use App\Services\ClientService;

class ClientController extends Controller
{
    protected $service;

    public function __construct(ClientService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $clients = auth()->user()->isAdmin()
            ? Client::all()
            : Client::where('user_id', auth()->id())->get();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(ClientRequest $request)
    {
        $client = $this->service->create($request->validated());

        return redirect()->route('clients.index')->with('success', 'تم إنشاء العميل بنجاح');
    }

    public function edit(Client $client)
    {
        $this->authorizeClient($client);

        return view('clients.edit', compact('client'));
    }

    public function update(ClientRequest $request, Client $client)
    {
        $this->authorizeClient($client);

        $this->service->update($client, $request->validated());

        return redirect()->route('clients.index')->with('success', 'تم تحديث العميل بنجاح');
    }

    public function destroy(Client $client)
    {
        $this->authorizeClient($client);
        $this->service->delete($client);

        return redirect()->route('clients.index')->with('success', 'تم حذف العميل بنجاح');
    }

    private function authorizeClient(Client $client)
    {
        if (auth()->user()->isUser() && $client->user_id !== auth()->id()) {
            abort(403, 'غير مصرح لك');
        }
    }
}
