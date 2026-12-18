<?php

namespace App\Http\Controllers;

//import model product
use App\Models\Departement; 

//import return type View
use Illuminate\View\View;

//import return type redirectResponse
use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

class DepartementController extends Controller
{
    public function index() : View
    {
        //get all departements
        $departements = Departement::withCount('divisions')->latest()->paginate(10);

        //render view with departements
        return view('departements.index', compact('departements'));
    }

        /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        return view('departements.create');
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
            'description'         => 'nullable|string',
        ]);

        //create product
        Departement::create([
            'name'         => $request->name,
            'description'   => $request->description,
        ]);

        //redirect to index
        return redirect()->route('departements.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function edit(Departement $departement){

        return view('departements.edit', compact('departement'));
    }

    public function update(Request $request, Departement $departement)
    {
        $request->validate([
            // Tambahkan validasi category_id di sini
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $departement->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('departements.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Departement $departement){

        $departement->delete();

        return redirect()->route('departements.index')->with('success', 'Produk berhasil dihapus!');
    }


}
