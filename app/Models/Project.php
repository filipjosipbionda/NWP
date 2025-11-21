<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'completed_tasks',
        'start_date',
        'end_date',
        'leader_id',
    ];

    // Voditelj projekta (user koji je kreirao projekt)
    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    // Članovi projektnog tima
    public function members()
    {
        return $this->belongsToMany(User::class, 'project_user');
    }
}
