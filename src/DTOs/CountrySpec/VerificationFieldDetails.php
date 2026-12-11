<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CountrySpec;

/**
 * CountrySpecVerificationFieldDetails
 */
final class VerificationFieldDetails extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'additional',
        'minimum',
    ];

    /**
     * Additional fields which are only required for some users.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $additional;
    /**
     * Fields which every account must eventually provide.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $minimum;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additional' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->additional = $list : parent::assignMember($name, $value),
            'minimum' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->minimum = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
