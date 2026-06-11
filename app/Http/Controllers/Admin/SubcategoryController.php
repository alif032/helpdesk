<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\SubcategoryRepositoryInterface;
use App\Models\Team;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SubcategoryController extends Controller
{
    protected $subcategoryRepo;

    // Inject Repository melalui constructor
    public function __construct(SubcategoryRepositoryInterface $subcategoryRepo)
    {
        $this->subcategoryRepo = $subcategoryRepo;
    }

    public function index()
    {
        return Inertia::render('Admin/Subcategory/index', [
            'subcategories' => $this->subcategoryRepo->getAll(),
            'teams' => Team::all() // Mengambil tim Aplikasi, Infrastruktur & Jaringan, Persandian
        ]);
    }

    // Fungsi menyimpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:subcategories,name',
            'team_id' => 'required|exists:teams,id',
        ]);

        $this->subcategoryRepo->create($validated);

        return redirect()->back()->with('success', 'Subkategori berhasil ditambahkan.');
    }

    // Fungsi update data
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:subcategories,name,' . $id,
            'team_id' => 'required|exists:teams,id',
        ]);

        $this->subcategoryRepo->update($id, $validated);

        return redirect()->back()->with('success', 'Subkategori berhasil diperbarui.');
    }

    // Fungsi hapus data
    public function destroy($id)
    {
        $this->subcategoryRepo->delete($id);

        return redirect()->back()->with('success', 'Subkategori berhasil dihapus.');
    }
}