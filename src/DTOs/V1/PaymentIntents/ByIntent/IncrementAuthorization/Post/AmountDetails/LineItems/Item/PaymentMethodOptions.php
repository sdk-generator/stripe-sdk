<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems\Item;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems\Item\PaymentMethodOptions\{
    Card, CardPresent, Klarna, Paypal
};

final class PaymentMethodOptions extends DTO
{
    public Card $card;

    public CardPresent $card_present;

    public Klarna $klarna;

    public Paypal $paypal;
}
