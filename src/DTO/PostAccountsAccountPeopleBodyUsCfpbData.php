<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPeopleBodyUsCfpbData extends DTO
{
    public PostAccountsAccountPeopleBodyUsCfpbDataEthnicityDetails $ethnicity_details;

    public PostAccountsAccountPeopleBodyUsCfpbDataRaceDetails $race_details;

    #[Length(max: 5000)]
    public string $self_identified_gender;
}
