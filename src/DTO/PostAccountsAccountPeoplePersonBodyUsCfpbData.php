<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPeoplePersonBodyUsCfpbData extends DTO
{
    public PostAccountsAccountPeoplePersonBodyUsCfpbDataEthnicityDetails $ethnicity_details;

    public PostAccountsAccountPeoplePersonBodyUsCfpbDataRaceDetails $race_details;

    #[Length(max: 5000)]
    public string $self_identified_gender;
}
