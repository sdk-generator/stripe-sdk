<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostTokensBodyPersonUsCfpbData extends DTO
{
    public PostTokensBodyPersonUsCfpbDataEthnicityDetails $ethnicity_details;

    public PostTokensBodyPersonUsCfpbDataRaceDetails $race_details;

    #[Length(max: 5000)]
    public string $self_identified_gender;
}
