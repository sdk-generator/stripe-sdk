<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Post\{CarrierText, Preferences};

final class Post extends DTO
{
    public string $card_logo;

    public CarrierText $carrier_text;

    public StringMap $expand;

    #[Length(max: 200)]
    public string $lookup_key;

    public StringMap $metadata;

    #[Length(max: 200)]
    public string $name;

    #[Required, Length(max: 5000)]
    public string $physical_bundle;

    public Preferences $preferences;

    public bool $transfer_lookup_key;
}
