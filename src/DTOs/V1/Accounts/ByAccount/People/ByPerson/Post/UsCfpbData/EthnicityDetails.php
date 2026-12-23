<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\People\ByPerson\Post\UsCfpbData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeoplePersonBodyUsCfpbDataEthnicityDetailsEthnicity;

final class EthnicityDetails extends DTO
{
    public PostAccountsAccountPeoplePersonBodyUsCfpbDataEthnicityDetailsEthnicity $ethnicity;

    #[Length(max: 5000)]
    public string $ethnicity_other;
}
