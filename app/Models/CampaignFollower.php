<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignFollower extends Model
{
    use HasFactory;


    protected $table = 'campaign_followers';


    protected $primaryKey = 'follower_id';

    protected $fillable = [
        'user_id',
        'campaign_id',
    ];
}