<?php

require_once '/../Repositories/TransactionRepository.php';

class TransactionController
{
    private $transactionRepository;

    public function __construct()
    {
        $this->transactionRepository = new TransactionRepository();
    }

    public function index()
    {
        $transactions = $this->transactionRepository->getAll();
        return $transactions;
    }
}
