<?php

namespace App\Livewire\Admin\Campaign;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads; 
use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ManageCampaign extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap';

    // Form
    public $campaign_id, $title, $category_id, $target_amount, $description;
    public $start_date, $end_date, $status = 'active';
    
    // Gambar
    public $thumbnail; 
    public $old_thumbnail; 

    public $isEditMode = false;

    // Rules Validasi
    protected function rules()
    {
        return [
            'title'         => 'required|min:5',
            'category_id'   => 'required|exists:categories,category_id',
            'target_amount' => 'required|numeric|min:10000',
            'description'   => 'required|min:10',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'status'        => 'required|in:active,inactive,finished',
            'thumbnail'     => $this->isEditMode ? 'nullable|image|max:2048' : 'required|image|max:2048', 
        ];
    }

    // --- MODAL ---
    public function showModal() {
        $this->resetForm();
        $this->dispatch('show-modal');
    }

    public function closeModal() {
        $this->resetForm();
        $this->dispatch('hide-modal');
    }

    // --- CRUD ---
    public function store()
    {
        $this->validate();

        // Upload Gambar
        $thumbnailPath = null;
        if ($this->thumbnail) {
            $thumbnailPath = $this->thumbnail->store('thumbnails', 'public');
        }

        Campaign::create([
            'title'         => $this->title,
            'category_id'   => $this->category_id,
            'target_amount' => $this->target_amount,
            'description'   => $this->description,
            'start_date'    => $this->start_date,
            'end_date'      => $this->end_date,
            'status'        => $this->status,
            'thumbnail'     => $thumbnailPath,
            'created_by'    => Auth::id(), 
        ]);

        session()->flash('success', 'Campaign berhasil dibuat!');
        $this->closeModal();
    }

    public function edit($id)
    {
        $campaign = Campaign::findOrFail($id);
        $this->campaign_id = $id;
        $this->title = $campaign->title;
        $this->category_id = $campaign->category_id;
        $this->target_amount = $campaign->target_amount;
        $this->description = $campaign->description;
        $this->start_date = $campaign->start_date->format('Y-m-d');
        $this->end_date = $campaign->end_date->format('Y-m-d');
        $this->status = $campaign->status;
        $this->old_thumbnail = $campaign->thumbnail;

        $this->isEditMode = true;
        $this->dispatch('show-modal');
    }

    // update
    public function update()
    {
        $this->validate();

        $campaign = Campaign::findOrFail($this->campaign_id);
        
        if ($this->thumbnail) {
            if ($campaign->thumbnail) {
                Storage::disk('public')->delete($campaign->thumbnail);
            }
            $newThumbnailPath = $this->thumbnail->store('thumbnails', 'public');
        } else {
            $newThumbnailPath = $campaign->thumbnail;
        }

        $campaign->update([
            'title'         => $this->title,
            'category_id'   => $this->category_id,
            'target_amount' => $this->target_amount,
            'description'   => $this->description,
            'start_date'    => $this->start_date,
            'end_date'      => $this->end_date,
            'status'        => $this->status,
            'thumbnail'     => $newThumbnailPath,
        ]);

        session()->flash('success', 'Campaign berhasil diperbarui!');
        $this->closeModal();
    }

    //hapus gambar
    public function delete($id)
    {
        $campaign = Campaign::findOrFail($id);
        if ($campaign->thumbnail) {
            Storage::disk('public')->delete($campaign->thumbnail);
        }
        $campaign->delete();
        session()->flash('success', 'Campaign dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['title', 'category_id', 'target_amount', 'description', 
        'start_date', 'end_date', 'status', 'thumbnail', 'campaign_id', 'old_thumbnail']);
        $this->isEditMode = false;
    }

    public function render()
    {
        return view('livewire.admin.campaign.manage-campaign', [
            'campaigns' => Campaign::with('category')->latest('campaign_id')->paginate(5),
            'categories' => Category::all(), 
        ])->extends('layouts.app');
    }
}