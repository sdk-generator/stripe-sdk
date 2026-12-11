<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post;

/**
 * cancellation_details_param
 *
 * Details about why this subscription was cancelled
 */
final class CancellationDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'comment' => [
            'maxLength' => 5000,
        ],
        'feedback_option' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $comment {
        set {
            $this->assigning('comment', $value);
            $this->comment = $value;
        }
    }
    public \StripeSDK\Enums\Feedback\IdCancellationDetailsEnum $feedback;
    public string $feedback_option {
        set {
            $this->assigning('feedback_option', $value);
            $this->feedback_option = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'comment' => $value === '' ? $this->comment = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->comment = $value : parent::assignMember($name, $value)),
            'feedback' => is_string($value) ? $this->feedback = \StripeSDK\Enums\Feedback\IdCancellationDetailsEnum::from($value) : parent::assignMember($name, $value),
            'feedback_option' => is_string($value) ? $this->feedback_option = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
