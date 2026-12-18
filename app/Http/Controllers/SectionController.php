<?php


namespace App\Http\Controllers;

use App\Models\Section; 

//import model departement
use App\Models\Departement; 

//import model divisi
use App\Models\Division; 

use Illuminate\Http\Request;

//import return type View
use Illuminate\View\View;

//import return type redirectResponse
use Illuminate\Http\RedirectResponse;

class SectionController extends Controller
{

    public function byDivision(Division $division)
    {
        return response()->json(
            $division->sections()
                ->select('id', 'name')
                ->orderBy('name')
                ->get()
        );
    }

    public function index(Request $request) : View
    {
        //get all sections
        $query = Section::query();

        if ($request->filled('division')) {
            $query->where('division_id', $request->division);
        }

        $sections = $query->paginate(10)->withQueryString();

        //render view with sections
        return view('sections.index', compact('sections'));
    }

    /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        $departements = Departement::orderBy('name')->get();

        return view('sections.create', compact('departements'));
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
            'division_id'         => 'required',
            'description'         => 'nullable|string',
        ]);

        //create product
        Section::create([
            'name'         => $request->name,
            'division_id'         => $request->division_id,
            'description'   => $request->description,
        ]);

        //redirect to index
        return redirect()->route('bagian.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function edit(Section $Section){

        return view('sections.edit', compact('Section'));
    }

    public function update(Request $request, Division $Division)
    {
        $request->validate([
            // Tambahkan validasi category_id di sini
            'name' => 'required|string|max:255',
            'division_id'         => 'required',
            'description' => 'nullable|string',
        ]);

        $Division->update([
            'name' => $request->name,
            'division_id'         => $request->division_id,
            'description' => $request->description,
        ]);

        return redirect()->route('sections.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Section $Section){

        $Section->delete();

        return redirect()->route('sections.index')->with('success', 'Produk berhasil dihapus!');
    }
}
