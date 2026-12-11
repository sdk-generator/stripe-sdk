<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Increment;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'increment_amount',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The amount to increment the authorization by. This amount is in the authorization currency and in the [smallest currency unit](https://docs.stripe.com/currencies#zero-decimal).
     */
    public int $increment_amount;
    /**
     * If set `true`, you may provide [amount](https://docs.stripe.com/api/issuing/authorizations/approve#approve_issuing_authorization-amount) to control how much to hold for the authorization.
     */
    public bool $is_amount_controllable;
}
