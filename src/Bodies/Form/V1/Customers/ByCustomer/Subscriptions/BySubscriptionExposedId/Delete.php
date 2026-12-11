<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId;

final class Delete extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Can be set to `true` if `at_period_end` is not set to `true`. Will generate a final invoice that invoices for any un-invoiced metered usage and new/pending proration invoice items.
     */
    public bool $invoice_now;
    /**
     * Can be set to `true` if `at_period_end` is not set to `true`. Will generate a proration invoice item that credits remaining unused time until the subscription period end.
     */
    public bool $prorate;
}
