<?php

namespace App\Repositories;

interface TransactionRepositoryInterface
{
    public function createTransaction(array $data);
    public function find($id);
    public function update($id, array $data);
}
