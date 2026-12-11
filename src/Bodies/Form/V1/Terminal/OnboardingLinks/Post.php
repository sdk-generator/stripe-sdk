<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Terminal\OnboardingLinks;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'link_options' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'link_options',
        'link_type',
    ];

    protected const array VALIDATION = [
        'on_behalf_of' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Specific fields needed to generate the desired link type.
     */
    public \StripeSDK\DTOs\V1\Terminal\OnboardingLinks\Post\LinkOptionsDTO $link_options;
    /**
     * The type of link being generated.
     */
    public \StripeSDK\Enums\LinkTypeEnum $link_type;
    /**
     * Stripe account ID to generate the link for.
     */
    public string $on_behalf_of {
        set {
            $this->assigning('on_behalf_of', $value);
            $this->on_behalf_of = $value;
        }
    }
}
