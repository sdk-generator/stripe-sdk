<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\Issuing\Cardholder\PreferredLocales;
use \StripeSDK\DTOs\{
    IssuingCardholderAddress, IssuingCardholderAuthorizationControls, IssuingCardholderCompany,
    IssuingCardholderIndividual, IssuingCardholderRequirements
};
use \StripeSDK\Enums\{CardholderStatus, CardholderType};

final class Cardholder extends DTO
{
    #[Required]
    public IssuingCardholderAddress $billing;

    public ?IssuingCardholderCompany $company;

    #[Required]
    public int $created;

    #[Length(max: 5000), NullableField]
    public ?string $email;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?IssuingCardholderIndividual $individual;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'issuing.cardholder';

    #[Length(max: 5000), NullableField]
    public ?string $phone_number;

    public ?PreferredLocales $preferred_locales;

    #[Required]
    public IssuingCardholderRequirements $requirements;

    public ?IssuingCardholderAuthorizationControls $spending_controls;

    #[Required]
    public CardholderStatus $status;

    #[Required]
    public CardholderType $type;
}
