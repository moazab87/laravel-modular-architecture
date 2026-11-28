<?php

namespace Modules\Reviews\Models;

use Illuminate\Database\Eloquent\Model;

final class Review extends Model
{
    protected $table = 'product_reviews';

    protected $fillable = ['product_id', 'rating', 'comment'];

    protected function casts(): array
    {
        return ['product_id' => 'integer', 'rating' => 'integer'];
    }

    public $timestamps = false;
}
