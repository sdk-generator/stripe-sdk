<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\CustomerSessions;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'components' => 'nested',
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'components',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'customer_account' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Configuration for each component. At least 1 component must be enabled.
     */
    public \StripeSDK\DTOs\V1\CustomerSessions\Post\CustomerSessionsComponentsDTO $components;
    /**
     * The ID of an existing customer for which to create the Customer Session.
     */
    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    /**
     * The ID of an existing Account for which to create the Customer Session.
     */
    public string $customer_account {
        set {
            $this->assigning('customer_account', $value);
            $this->customer_account = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
