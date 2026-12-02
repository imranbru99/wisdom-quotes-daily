<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteCard extends Model
{
    protected $table = 'quote_cards';

    protected $fillable = ['quote_line', 'source_name', 'shown_on', 'verified', 'tradition', 'share', 'note'];

    protected $casts = ['shown_on' => 'date', 'verified' => 'boolean', 'share' => 'boolean'];
}
