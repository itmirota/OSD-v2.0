<?php


namespace App\Http\Controllers;

//import model product
use App\Models\Division; 
use App\Models\Departement; 


use Illuminate\Http\Request;

//import return type View
use Illuminate\View\View;

//import return type redirectResponse
use Illuminate\Http\RedirectResponse;

class DivisionController extends Controller
{

    public function byDepartement(Departement $departement)
    {
        return response()->json(
            $departement->divisions()
                ->select('id', 'name')
                ->orderBy('name')
                ->get()
        );
    }
    
    public function index(Request $request)
    {
        $query = Division::withCount('sections');

        if ($request->filled('departement')) {
            $query->where('departement_id', $request->departement);
        }

        $divisions = $query->get();

        return view('divisions.index', compact('divisions'));
    }

    /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        $departements = Departement::all();
        return view('divisions.create', compact('departements'));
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
            'departement_id'         => 'required',
            'description'         => 'nullable|string',
        ]);

        //create product
        Division::create([
            'name'         => $request->name,
            'departement_id'         => $request->departement_id,
            'description'   => $request->description,
        ]);

        //redirect to index
        return redirect()->route('divisions.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function edit(Division $Division){

        return view('divisions.edit', compact('Division'));
    }

    public function update(Request $request, Division $Division)
    {
        $request->validate([
            // Tambahkan validasi category_id di sini
            'name' => 'required|string|max:255',
            'departement_id'         => 'required',
            'description' => 'nullable|string',
        ]);

        $Division->update([
            'name' => $request->name,
            'departement_id'         => $request->departement_id,
            'description' => $request->description,
        ]);

        return redirect()->route('divisions.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Division $Division){

        $Division->delete();

        return redirect()->route('divisions.index')->with('success', 'Produk berhasil dihapus!');
    }
}
