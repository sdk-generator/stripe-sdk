<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Subscriptions\BySubscription\Pause;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'bill_for' => 'nested',
        'expand' => 'nested',
    ];

    /**
     * Controls what to bill for when pausing the subscription.
     */
    public \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Pause\Post\BillForDTO $bill_for;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Determines how to handle debits and credits when pausing. Defaults to `pending_invoice_item`.
     */
    public \StripeSDK\Enums\InvoicingBehaviorEnum $invoicing_behavior;
    /**
     * The type of pause to apply. Defaults to `subscription`.
     */
    public \StripeSDK\Enums\Object\SubscriptionEnum $type;
}
