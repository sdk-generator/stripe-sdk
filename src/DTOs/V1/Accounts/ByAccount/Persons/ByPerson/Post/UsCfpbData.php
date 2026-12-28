<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\UsCfpbData\{EthnicityDetails, RaceDetails};

final class UsCfpbData extends DTO
{
    public EthnicityDetails $ethnicity_details;

    public RaceDetails $race_details;

    #[Length(max: 5000)]
    public string $self_identified_gender;
}
