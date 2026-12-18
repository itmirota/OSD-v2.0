<?php

namespace App\Http\Controllers;

//import model
use App\Models\WorkArea; 

//import return type View
use Illuminate\View\View;

//import return type redirectResponse
use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

class WorkAreaController extends Controller
{
    public function index() : View
    {
        //get all departements
        $work_areas = WorkArea::latest()->paginate(10);

        //render view with departements
        return view('workAreas.index', compact('work_areas'));
    }

        /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        return view('workAreas.create');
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
        WorkArea::create([
            'name'         => $request->name,
        ]);

        //redirect to index
        return redirect()->route('work-area.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function edit(WorkArea $workArea){

        return view('workAreas.edit', compact('workArea'));
    }

    public function update(Request $request, WorkArea $workArea)
    {
        $request->validate([
            // Tambahkan validasi category_id di sini
            'name' => 'required|string|max:255',
        ]);

        $workArea->update([
            'name' => $request->name,
        ]);

        return redirect()->route('work-area.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(WorkArea $workArea){

        $workArea->delete();

        return redirect()->route('work-area.index')->with('success', 'Produk berhasil dihapus!');
    }


}
