<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Services\CategoryService;
use App\Http\Controllers\Api\BaseController;

class CategoryController extends BaseController
{
    protected CategoryService $svc;

    public function __construct(CategoryService $svc)
    {
        $this->svc = $svc;
    }

    public function index()
    {
        return $this->success(
            $this->svc->all(),
            'Berhasil menarik semua data Kategori'
        );
    }

    public function store(StoreCategoryRequest $req)
    {
        $cat = $this->svc->create($req->validated());

        return $this->success(
            $cat,
            'Kategori berhasil dibuat',
            201
        );
    }

    public function show($id)
    {
        try {
            $cat = $this->svc->find($id);

            return $this->success(
                $cat,
                'Berhasil menarik satu data Kategori'
            );
        } catch (\Exception $e) {
            return $this->error(
                'Kategori tidak ditemukan',
                404
            );
        }
    }

    public function update(UpdateCategoryRequest $req, $id)
    {
        $cat = $this->svc->update($id, $req->validated());

        return $this->success(
            $cat,
            'Kategori berhasil diperbarui'
        );
    }

    public function destroy($id)
    {
        $this->svc->delete($id);

        return response()->json(null, 204);
    }
}