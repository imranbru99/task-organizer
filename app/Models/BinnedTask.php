<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BinnedTask extends Model
{
    protected $table = 'binned_tasks';

    protected $fillable = ['task', 'bin_name', 'pinned', 'bin_note'];

    protected $casts = ['pinned' => 'boolean'];
}
