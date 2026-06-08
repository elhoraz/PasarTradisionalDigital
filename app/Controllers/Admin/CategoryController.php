<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Kelola Kategori',
            'categories' => $this->categoryModel->getCategoriesWithProductCount(),
        ];
        return view('admin/categories/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Kategori'];
        return view('admin/categories/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_category' => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $catData = [
            'nama_category' => $this->request->getPost('nama_category'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'gambar_ikon'   => $this->request->getPost('gambar_ikon') ?: 'bi-tag',
        ];

        $this->categoryModel->insert($catData);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $data = [
            'title'    => 'Edit Kategori',
            'category' => $category,
        ];
        return view('admin/categories/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_category' => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $catData = [
            'nama_category' => $this->request->getPost('nama_category'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'gambar_ikon'   => $this->request->getPost('gambar_ikon') ?: ($this->categoryModel->find($id)['gambar_ikon'] ?? 'bi-tag'),
        ];

        $this->categoryModel->update($id, $catData);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
