<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Client;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();
         return view('clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){

    $request->validate([
        'company' => 'required',
        'vat'     => 'required',
        'address' => 'required',
    ]);

    \App\Models\Client::create($request->all());

    return redirect()->route('clients.index');
}
  /**
     * Display the specified resource.
     */
   public function show(Client $client)
{
    return view('clients.show', compact('client'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       $client = \App\Models\Client::findOrFail($id);
    return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Client $client)
{
    $request->validate([
        'company' => 'required',
        'vat'     => 'required',
        'address' => 'required',
    ]);

    $client->update($request->all());

    return redirect()->route('clients.index');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $client = \App\Models\Client::findOrFail($id);
    $client->delete();
    return redirect()->route('clients.index');
    
    
}
public function deletedItems ()
{  
 $clients = Client::onlyTrashed()->get();
 return view('clients.deleted_items',compact('clients'));
}

public function restore($id)
{
 $client = Client::withTrashed()->findOrFail($id);
 $client->restore();
 return redirect()->route('clients.index')-> with('success');
}
}
