<?php

namespace App\Livewire\Admin\Log;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ActivityLog;
use Livewire\Attributes\Layout;


class ActivityList extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {

        $logs = ActivityLog::with('user')
                    ->latest()
                    ->paginate(15);

        return view('livewire.admin.log.activity-list', [
            'logs' => $logs  
        ])->extends('layouts.app');
    }
}