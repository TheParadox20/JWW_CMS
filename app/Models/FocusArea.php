<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use Database\Factories\FocusAreaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'sort_order'])]
class FocusArea extends Model
{
    /** @use HasFactory<FocusAreaFactory> */
    use HasFactory, HasSortOrder;

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }
}
