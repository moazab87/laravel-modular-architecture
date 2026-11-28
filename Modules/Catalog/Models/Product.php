<?php

namespace Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Model;

final class Product extends Model
{
    protected $table = 'catalog_products';

    protected $fillable = ['name'];

    public $timestamps = false;
}
