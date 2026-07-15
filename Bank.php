<?php

class BankAccount {

    private $balance;

    public function __construct($initialBalance = 0) {
        if ($initialBalance >= 0) {
            $this->balance = $initialBalance;
        } else {
            $this->balance = 0;
            echo " خطأ: لا يمكن تعيين رصيد ابتدائي سالب! تم ضبط الرصيد تلقائياً على 0.<br>";
        }
    }

    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            echo " تم إيداع: <strong>$amount</strong> | الرصيد الحالي: <strong>" . $this->getBalance() . "</strong><br>";
        } else {
            echo " خطأ: يجب أن يكون مبلغ الإيداع أكبر من الصفر.<br>";
        }
    }

    public function withdraw($amount) {
        if ($amount <= 0) {
            echo " خطأ: يجب أن يكون مبلغ السحب أكبر من الصفر.<br>";
            return;
        }

        if ($amount > $this->balance) {
            echo " فشلت العملية: رصيدك غير كافٍ لسحب <strong>$amount</strong> (الرصيد المتاح حالياً: <strong>" . $this->getBalance() . "</strong>)<br>";
        } else {
            $this->balance -= $amount;
            echo " تم سحب: <strong>$amount</strong> | الرصيد المتبقي: <strong>" . $this->getBalance() . "</strong><br>";
        }
    }

    public function getBalance() {
        return $this->balance;
    }
}



echo "<h2> تجربة نظام الحساب البنكي</h2>";


$myAccount = new BankAccount(100);


$myAccount->deposit(0); 



$myAccount->withdraw(200); 


$myAccount->deposit(-50); 

echo "<br><strong> الرصيد النهائي في الحساب: " . $myAccount->getBalance() . "</strong><br>";

?>