<?php

namespace Modules\Catalog\Contracts;

interface ProductLookup
{
    public function exists(int $productId): bool;
}
