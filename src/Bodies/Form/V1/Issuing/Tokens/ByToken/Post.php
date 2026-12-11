<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Issuing\Tokens\ByToken;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'status',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Specifies which status the token should be updated to.
     */
    public \StripeSDK\Enums\Status\ByTokenEnum $status;
}
