<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Subscriptions\BySubscription\Migrate;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'billing_mode' => 'nested',
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'billing_mode',
    ];

    /**
     * Controls how prorations and invoices for subscriptions are calculated and orchestrated.
     */
    public \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Migrate\Post\BillingModeDTO $billing_mode;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
