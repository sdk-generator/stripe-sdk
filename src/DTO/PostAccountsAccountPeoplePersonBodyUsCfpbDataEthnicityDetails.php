<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeoplePersonBodyUsCfpbDataEthnicityDetailsEthnicity;

final class PostAccountsAccountPeoplePersonBodyUsCfpbDataEthnicityDetails extends DTO
{
    public PostAccountsAccountPeoplePersonBodyUsCfpbDataEthnicityDetailsEthnicity $ethnicity;

    #[Length(max: 5000)]
    public string $ethnicity_other;
}
