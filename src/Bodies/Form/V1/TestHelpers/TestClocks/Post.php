<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\TestClocks;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'frozen_time',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'name' => [
            'maxLength' => 300,
        ],
    ];

    /**
     * Existing customer this test clock will be attached to. Once attached, customers can't be removed from a test clock.
     */
    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The initial frozen time for this test clock.
     * Format: unix-time
     */
    public int $frozen_time;
    /**
     * The name for this test clock.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
}
