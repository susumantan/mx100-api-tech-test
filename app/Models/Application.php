<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['work_id', 'user_id', 'cover_letter_path'])]
class Application extends Model
{
    public function freelancer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function work()
    {
        return $this->belongsTo(Work::class, 'work_id');
    }
}
