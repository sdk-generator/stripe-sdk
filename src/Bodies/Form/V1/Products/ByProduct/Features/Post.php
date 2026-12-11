<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Products\ByProduct\Features;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'entitlement_feature',
    ];

    protected const array VALIDATION = [
        'entitlement_feature' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The ID of the [Feature](https://docs.stripe.com/api/entitlements/feature) object attached to this product.
     */
    public string $entitlement_feature {
        set {
            $this->assigning('entitlement_feature', $value);
            $this->entitlement_feature = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
