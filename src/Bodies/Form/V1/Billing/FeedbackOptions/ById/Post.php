<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Billing\FeedbackOptions\ById;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 100,
        ],
    ];

    /**
     * The text of the feedback option, which customers see when canceling. Maximum 100 characters.
     */
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
