<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentIntents\ByIntent\Cancel;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'cancellation_reason' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Reason for canceling this PaymentIntent. Possible values are: `duplicate`, `fraudulent`, `requested_by_customer`, or `abandoned`
     */
    public \StripeSDK\Enums\CancellationReason\IntentCancelEnum $cancellation_reason {
        set {
            $this->assigning('cancellation_reason', $value);
            $this->cancellation_reason = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
