<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Customers\ByCustomer\CashBalance;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'settings' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A hash of settings for this cash balance.
     */
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\CashBalance\Post\CashBalanceSettingsDTO $settings;
}
