<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Reject;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'rejection_reasons' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'rejection_reasons',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The reason(s) the personalization design was rejected.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Reject\Post\RejectionReasonsDTO $rejection_reasons;
}
