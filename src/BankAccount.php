<?php

namespace App;

use InvalidArgumentException;

class BankAccount
{
    private float $balance;
    /** @var array<int, array<string, string>> */
    private array $transactions = [];

    public function __construct(float $balance = 0.0)
    {
        if ($balance < 0) {
            throw new InvalidArgumentException('Начальный баланс не может быть отрицательным');
        }

        $this->balance = round($balance, 2);
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Сумма должна быть больше нуля');
        }

        $this->balance = round($this->balance + $amount, 2);
        $this->transactions[] = [
            'name' => 'deposit',
            'time' => date('Y-m-d H:i:s'),
            'message' => 'Пополнение на ' . $amount,
        ];
    }

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Сумма должна быть больше нуля');
        }

        if ($amount > $this->balance) {
            throw new InvalidArgumentException('Недостаточно средств');
        }

        $this->balance = round($this->balance - $amount, 2);
        $this->transactions[] = [
            'name' => 'withdraw',
            'time' => date('Y-m-d H:i:s'),
            'message' => 'Снятие ' . $amount,
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function getStatement(): array
    {
        return $this->transactions;
    }
}
