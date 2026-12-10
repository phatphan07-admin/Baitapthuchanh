<?php
class Bankaccount {
    private float $balance = 0;

    // public function __construct($initialBalance) {
    //     $this->balance = $initialBalance;
    // }

    public function deposit($amount): void {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Deposit amount must be positive.");
        }
        $this->balance += $amount;
    }

    public function getBalance() {
        return $this->balance;
    }
}

$nap1 = new Bankaccount();
$nap1->deposit(10000);
echo $nap1 -> getBalance(); // Kết quả: 1000

?>