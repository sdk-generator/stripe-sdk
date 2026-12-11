<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\ProductCatalog\TrialOffers\ById;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    /**
     * Whether the trial offer can be used for new purchases.
     */
    public bool $active;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
