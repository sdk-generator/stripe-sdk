<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostIssuingPersonalizationDesignsBody extends DTO
{
    public string $card_logo;

    public PostIssuingPersonalizationDesignsBodyCarrierText $carrier_text;

    public StringMap $expand;

    #[Length(max: 200)]
    public string $lookup_key;

    public StringMap $metadata;

    #[Length(max: 200)]
    public string $name;

    #[Required, Length(max: 5000)]
    public string $physical_bundle;

    public PostIssuingPersonalizationDesignsBodyPreferences $preferences;

    public bool $transfer_lookup_key;
}
