<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Post\Preferences;
use \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Post\CarrierText\Option1;

final class Post extends DTO
{
    public string $card_logo;

    public string|Option1 $carrier_text;

    public StringMap $expand;

    public string $lookup_key;

    public StringMap $metadata;

    public string $name;

    #[Length(max: 5000)]
    public string $physical_bundle;

    public Preferences $preferences;

    public bool $transfer_lookup_key;
}
