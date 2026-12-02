<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LotusNote extends Model
{
    protected $table = 'lotus_notes';

    protected $fillable = ['chapter_name', 'translation', 'read_on', 'discuss_line', 'group_name', 'discussed', 'note'];

    protected $casts = ['read_on' => 'date', 'discussed' => 'boolean'];
}
