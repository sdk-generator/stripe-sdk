<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\{BillingDetails, Card, UsBankAccount};
use \StripeSDK\Enums\V1\PaymentMethods\ByPaymentMethod\PostAllowRedisplay;

final class Post extends DTO
{
    public PostAllowRedisplay $allow_redisplay;

    public BillingDetails $billing_details;

    public Card $card;

    public StringMap $expand;

    public string|stdClass $metadata;

    public UsBankAccount $us_bank_account;
}
