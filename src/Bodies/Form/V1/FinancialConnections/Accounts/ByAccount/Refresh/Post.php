<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\FinancialConnections\Accounts\ByAccount\Refresh;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'features' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'features',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The list of account features that you would like to refresh.
     */
    public \StripeSDK\Collections\FeaturesEnumArray $features;
}
