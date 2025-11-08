<?php

namespace App\Interfaces;

use Illuminate\Support\Collection;

interface TransactionRepositoryInterface
{
    public function get(): Collection;
}
