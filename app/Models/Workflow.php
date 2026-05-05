<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Workflow extends Model {
    protected $fillable = ['resource_type','resource_id','status','current_step','approved_by','approved_at'];

    protected $casts = [
        'approved_at' => 'datetime',
    ];
}
