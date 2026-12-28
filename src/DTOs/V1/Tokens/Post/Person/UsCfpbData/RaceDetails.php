<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person\UsCfpbData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Tokens\Post\Person\UsCfpbData\RaceDetails\Race;

final class RaceDetails extends DTO
{
    public Race $race;

    #[Length(max: 5000)]
    public string $race_other;
}
