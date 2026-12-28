<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PersonRaceDetails\Race;

final class PersonRaceDetails extends DTO
{
    public ?Race $race;

    #[Length(max: 5000), NullableField]
    public ?string $race_other;
}
