<?php

namespace App\Repositories;

use App\Models\Transaction;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function createTransaction(array $data)
    {
        return Transaction::create($data);
    }

    public function find($id)
    {
        return Transaction::find($id);
    }

    public function update($id, array $data)
    {
        $t = Transaction::find($id);
        if (!$t) return null;
        $t->update($data);
        return $t;
    }
}
