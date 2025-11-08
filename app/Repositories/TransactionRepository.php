<?php

namespace App\Repositories;

use App\Interfaces\TransactionRepositoryInterface;
use App\Models\Transaction;
use Illuminate\Support\Collection;

class TransactionRepository implements TransactionRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(public Transaction $transaction)
    {
        //
    }

    public function get(): Collection {
        return $this->transaction->orderByDesc('id')->get();
    }
}
