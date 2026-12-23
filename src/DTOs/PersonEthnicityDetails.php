<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PersonEthnicityDetailsEthnicity;

final class PersonEthnicityDetails extends DTO
{
    public ?PersonEthnicityDetailsEthnicity $ethnicity;

    #[Length(max: 5000), NullableField]
    public ?string $ethnicity_other;
}
