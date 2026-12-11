<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Tax\Registrations;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'active_from' => 'nested',
        'country_options' => 'nested',
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'active_from',
        'country',
        'country_options',
    ];

    protected const array VALIDATION = [
        'country' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Time at which the Tax Registration becomes active. It can be either `now` to indicate the current time, or a future timestamp measured in seconds since the Unix epoch.
     */
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\ActiveFromDTO $active_from;
    /**
     * Two-letter country code ([ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2)).
     */
    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    /**
     * Specific options for a registration in the specified `country`.
     */
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptionsDTO $country_options;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * If set, the Tax Registration stops being active at this time. If not set, the Tax Registration will be active indefinitely. Timestamp measured in seconds since the Unix epoch.
     * Format: unix-time
     */
    public int $expires_at;
}
