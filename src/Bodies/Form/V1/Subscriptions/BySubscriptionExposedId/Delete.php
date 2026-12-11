<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Subscriptions\BySubscriptionExposedId;

final class Delete extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'cancellation_details' => 'nested',
        'expand' => 'nested',
    ];

    /**
     * Details about why this subscription was cancelled
     */
    public \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Delete\CancellationDetailsDTO $cancellation_details;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Will generate a final invoice that invoices for any un-invoiced metered usage and new/pending proration invoice items. Defaults to `false`.
     */
    public bool $invoice_now;
    /**
     * Will generate a proration invoice item that credits remaining unused time until the subscription period end. Defaults to `false`.
     */
    public bool $prorate;
}
