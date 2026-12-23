<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\{
    File, IssuingPersonalizationDesignCarrierText, IssuingPersonalizationDesignPreferences,
    IssuingPersonalizationDesignRejectionReasons
};
use \StripeSDK\Enums\Issuing\PersonalizationDesignStatus;

final class PersonalizationDesign extends DTO
{
    public string|File|null $card_logo;

    public ?IssuingPersonalizationDesignCarrierText $carrier_text;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Length(max: 5000), NullableField]
    public ?string $lookup_key;

    #[Required]
    public StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Wire('object')]
    public const string OBJECT = 'issuing.personalization_design';

    #[Required]
    public string|PhysicalBundle $physical_bundle;

    #[Required]
    public IssuingPersonalizationDesignPreferences $preferences;

    #[Required]
    public IssuingPersonalizationDesignRejectionReasons $rejection_reasons;

    #[Required]
    public PersonalizationDesignStatus $status;
}
