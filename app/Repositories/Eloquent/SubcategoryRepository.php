<?php

namespace App\Repositories\Eloquent;

use App\Models\Subcategory;
use App\Repositories\Interfaces\SubcategoryRepositoryInterface;

class SubcategoryRepository implements SubcategoryRepositoryInterface
{
    protected $subcategory;

    public function __construct(Subcategory $subcategory)
    {
        $this->subcategory = $subcategory;
    }

    public function getAll()
    {
        // Mengambil data subkategori beserta info Tim terkait
        return $this->subcategory->with('team')->latest()->get();
    }

    public function getById($id)
    {
        return $this->subcategory->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->subcategory->create($data);
    }

    public function update($id, array $data)
    {
        $sub = $this->getById($id);
        $sub->update($data);
        return $sub;
    }

    public function delete($id)
    {
        return $this->getById($id)->delete();
    }
}