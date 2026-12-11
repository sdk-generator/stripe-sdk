<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\BalanceSettings;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'payments' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Settings that apply to the [Payments Balance](https://docs.stripe.com/api/balance).
     */
    public \StripeSDK\DTOs\V1\BalanceSettings\Post\BalanceSettingsPaymentsDTO $payments;
}
