<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PersonEthnicityDetails\Ethnicity;

final class PersonEthnicityDetails extends DTO
{
    public ?Ethnicity $ethnicity;

    #[Length(max: 5000), NullableField]
    public ?string $ethnicity_other;
}
