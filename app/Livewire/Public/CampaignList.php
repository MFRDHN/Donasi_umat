<?php

namespace App\Livewire\Public; 

use Livewire\Component;
use App\Models\Campaign;
use Livewire\WithPagination; 

class CampaignList extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap'; 

    public function render()
    {

        $campaigns = Campaign::with('category')
                            ->where('status', 'active')
                            ->latest('campaign_id')
                            ->paginate(6); 

        return view('livewire.public.campaign-list', [
            'campaigns' => $campaigns
        ]);
        
    }
}