<?php

namespace App\Http\Controllers;

//import model
use App\Models\Position; 

//import return type View
use Illuminate\View\View;

//import return type redirectResponse
use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index() : View
    {
        //get all position
        $positions = Position::latest()->paginate(10);

        //render view with positions
        return view('positions.index', compact('positions'));
    }

        /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        return view('positions.create');
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        //validate form
        $request->validate([
            'name'         => 'required|string|max:255',
        ]);

        //create product
        Position::create([
            'name'         => $request->name,
        ]);

        //redirect to index
        return redirect()->route('positions.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function edit(Position $position){

        return view('positions.edit', compact('position'));
    }

    public function update(Request $request, Position $position)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $position->update([
            'name' => $request->name,
        ]);

        return redirect()->route('positions.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Position $position){

        $position->delete();

        return redirect()->route('positions.index')->with('success', 'Produk berhasil dihapus!');
    }


}
