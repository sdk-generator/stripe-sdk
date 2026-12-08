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
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * If set, the registration stops being active at this time. If not set, the registration will be active indefinitely. It can be either `now` to indicate the current time, or a timestamp measured in seconds since the Unix epoch.
     */
    public \StripeSDK\DTOs\V1\Tax\Registrations\ById\Post\ExpiresAtDTO $expires_at;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
