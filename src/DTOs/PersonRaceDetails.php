<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PersonRaceDetailsRace;

final class PersonRaceDetails extends DTO
{
    public ?PersonRaceDetailsRace $race;

    #[Length(max: 5000), NullableField]
    public ?string $race_other;
}
