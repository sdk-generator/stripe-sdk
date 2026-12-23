<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PersonUsCfpbData extends DTO
{
    public ?PersonEthnicityDetails $ethnicity_details;

    public ?PersonRaceDetails $race_details;

    #[Length(max: 5000), NullableField]
    public ?string $self_identified_gender;
}
