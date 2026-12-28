<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails\Option1\LineItems\Item;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails\Option1\LineItems\Item\PaymentMethodOptions\{
    Card, CardPresent, Klarna, Paypal
};

final class PaymentMethodOptions extends DTO
{
    public Card $card;

    public CardPresent $card_present;

    public Klarna $klarna;

    public Paypal $paypal;
}
