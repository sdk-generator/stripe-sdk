<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Tax\Registrations\ById;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'active_from' => 'nested',
        'expand' => 'nested',
        'expires_at' => 'nested',
    ];

    /**
     * Time at which the registration becomes active. It can be either `now` to indicate the current time, or a timestamp measured in seconds since the Unix epoch.
     */
    public \StripeSDK\DTOs\V1\Tax\Registrations\ById\Post\ActiveFromDTO $active_from;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * If set, the registration stops being active at this time. If not set, the registration will be active indefinitely. It can be either `now` to indicate the current time, or a timestamp measured in seconds since the Unix epoch.
     */
    public \StripeSDK\DTOs\V1\Tax\Registrations\ById\Post\ExpiresAtDTO|\SDKGenerator\Runtime\Clear $expires_at;
}
