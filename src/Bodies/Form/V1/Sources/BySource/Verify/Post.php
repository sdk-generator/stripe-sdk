<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Sources\BySource\Verify;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'values' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'values',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The values needed to verify the source.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $values;
}
