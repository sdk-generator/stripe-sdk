<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Charges\ByCharge\Refunds\ByRefund;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    public \StripeSDK\DTOs\V1\Charges\ByCharge\Refunds\ByRefund\Post\ByRefundMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
}
