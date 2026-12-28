<?php
//NAME: Issah Issah Sani
//STUDENT ID: 22443582
//QUESTION 3
declare(strict_types=1);
// 1. Backed Enum
enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}


// 2. PaymentMethod Interface
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}


// 3a. MobileMoney Class
class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must be 10 digits starting with 0."
            );
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}


// 3b. CardPayment Class
class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}


// 3c. CashPayment Class
class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}


// 3d. BankTransfer Class
class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {}

    public function getName(): string
    {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}


// 4. Checkout Function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f\nPayment Method: %s\nFee: GHS %.2f\nTotal: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}