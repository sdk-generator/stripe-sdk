<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Status26;

final class IssuingPersonalizationDesign extends DTO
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
    public string|IssuingPhysicalBundle $physical_bundle;

    #[Required]
    public IssuingPersonalizationDesignPreferences $preferences;

    #[Required]
    public IssuingPersonalizationDesignRejectionReasons $rejection_reasons;

    #[Required]
    public Status26 $status;
}
