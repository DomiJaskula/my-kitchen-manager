<?php

namespace App\Http\Controllers;

use App\Models\FridgeItem;
use Illuminate\Http\Request;

class FridgeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('fridge.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('fridge.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        FridgeItem::create($validated);

        return redirect()->route('fridge.index')->with('success', 'Item added to your fridge.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FridgeItem $fridgeItem)
    {
        return view('fridge.form', compact('fridgeItem'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FridgeItem $fridgeItem)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $fridgeItem->update($validated);

        return redirect()->route('fridge.index')->with('success', 'Fridge item updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
