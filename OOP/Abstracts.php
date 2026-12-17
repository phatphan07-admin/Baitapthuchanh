<?php
abstract class Payment {
    abstract pay(amount: number): void;
}

class VisaPayment extends Payment {
    pay(amount: number): void {
        console.log(`Processing Visa payment of $${amount}`);
    }
}

class MomoPayment extends Payment {
    pay(amount: number): void {
        console.log(`Processing Momo payment of $${amount}`);
    }
}

class PaypalPayment extends Payment {
    pay(amount: number): void {
        console.log(`Processing Paypal payment of $${amount}`);
    }
}


?>