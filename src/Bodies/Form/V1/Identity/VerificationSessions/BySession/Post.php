<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Identity\VerificationSessions\BySession;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'deepObject',
        'options' => 'nested',
        'provided_details' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post\BySessionMetadataMap $metadata;
    /**
     * A set of options for the session’s verification checks.
     */
    public \StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post\BySessionOptionsDTO $options;
    /**
     * Details provided about the user being verified. These details may be shown to the user.
     */
    public \StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post\ProvidedDetailsDTO $provided_details;
    /**
     * The type of [verification check](https://docs.stripe.com/identity/verification-checks) to be performed.
     */
    public \StripeSDK\Enums\V1\Identity\VerificationSessions\BySession\Post\BySessionTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\Identity\VerificationSessions\BySession\Post\BySessionTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
