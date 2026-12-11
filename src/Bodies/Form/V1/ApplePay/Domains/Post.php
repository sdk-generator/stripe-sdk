<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\ApplePay\Domains;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'domain_name',
    ];

    public string $domain_name;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
