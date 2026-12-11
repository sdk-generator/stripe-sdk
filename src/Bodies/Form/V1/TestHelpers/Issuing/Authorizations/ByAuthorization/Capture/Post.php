<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'purchase_details' => 'nested',
    ];

    /**
     * The amount to capture from the authorization. If not provided, the full amount of the authorization will be captured. This amount is in the authorization currency and in the [smallest currency unit](https://docs.stripe.com/currencies#zero-decimal).
     */
    public int $capture_amount;
    /**
     * Whether to close the authorization after capture. Defaults to true. Set to false to enable multi-capture flows.
     */
    public bool $close_authorization;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Additional purchase information that is optionally provided by the merchant.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetailsDTO $purchase_details;
}
