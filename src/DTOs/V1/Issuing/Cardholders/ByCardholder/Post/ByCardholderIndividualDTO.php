<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post;

/**
 * individual_param
 *
 * Additional information about an `individual` cardholder.
 */
final class ByCardholderIndividualDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Individual\CardIssuingDTO $card_issuing;
    public \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Individual\IndividualDobDTO $dob;
    public string $first_name;
    public string $last_name;
    public \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Individual\IndividualVerificationDTO $verification;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'first_name' => is_string($value) ? $this->first_name = $value : parent::assignMember($name, $value),
            'last_name' => is_string($value) ? $this->last_name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
