<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\SetupIntents\ByIntent\Cancel;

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
     * Reason for canceling this SetupIntent. Possible values are: `abandoned`, `requested_by_customer`, or `duplicate`
     */
    public \StripeSDK\Enums\CancellationReason\SetupIntentEnum $cancellation_reason {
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
