<?php

namespace App\Livewire\Admin\Category;

use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;

class ManageCategory extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    
    public $name, $description, $category_id;
    public $isEditMode = false; 


    protected $rules = [
        'name' => 'required|min:3|unique:categories,name',
        'description' => 'nullable|string',
    ];

    // --- LOGIKA MODAL ---
    public function showModal()
    {
        $this->resetForm();
        $this->dispatch('show-modal'); 
    }

    public function closeModal()
    {
        $this->resetForm();
        $this->dispatch('hide-modal'); 
    }

    // --- LOGIKA CRUD ---

    // 1. CREATE 
    public function store()
    {
        $this->validate(); 

        Category::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);

        session()->flash('success', 'Kategori berhasil ditambahkan!');
        $this->closeModal();
    }

    // 2. EDIT 
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->category_id = $id;
        $this->name = $category->name;
        $this->description = $category->description;
        
        $this->isEditMode = true; 
        $this->dispatch('show-modal');
    }

    // 3. UPDATE 
    public function update()
    {
        // Validasi khusus update 
        $this->validate([
            'name' => 'required|min:3|unique:categories,name,' . $this->category_id . ',category_id',
            'description' => 'nullable|string',
        ]);

        $category = Category::findOrFail($this->category_id);
        $category->update([
            'name' => $this->name,
            'description' => $this->description,
        ]);

        session()->flash('success', 'Kategori berhasil diperbarui!');
        $this->closeModal();
    }

    // 4. DELETE 
    public function delete($id)
    {
        Category::findOrFail($id)->delete();
        session()->flash('success', 'Kategori berhasil dihapus.');
    }

    // Reset 
    public function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->category_id = null;
        $this->isEditMode = false;
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.category.manage-category', [
            'categories' => Category::latest('category_id')->paginate(5)
        ])->extends('layouts.app'); 
    }
}