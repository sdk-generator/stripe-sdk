<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostIssuingPersonalizationDesignsPersonalizationDesignBody extends DTO
{
    public string $card_logo;

    public string|PostIssuingPersonalizationDesignsPersonalizationDesignBodyCarrierTextOption1 $carrier_text;

    public StringMap $expand;

    public string $lookup_key;

    public StringMap $metadata;

    public string $name;

    #[Length(max: 5000)]
    public string $physical_bundle;

    public PostIssuingPersonalizationDesignsPersonalizationDesignBodyPreferences $preferences;

    public bool $transfer_lookup_key;
}
