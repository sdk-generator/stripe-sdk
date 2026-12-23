<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\AllowRedisplay;

final class PostPaymentMethodsPaymentMethodBody extends DTO
{
    public AllowRedisplay $allow_redisplay;

    public PostPaymentMethodsPaymentMethodBodyBillingDetails $billing_details;

    public PostPaymentMethodsPaymentMethodBodyCard $card;

    public StringMap $expand;

    public string|stdClass $metadata;

    public PostPaymentMethodsPaymentMethodBodyUsBankAccount $us_bank_account;
}
