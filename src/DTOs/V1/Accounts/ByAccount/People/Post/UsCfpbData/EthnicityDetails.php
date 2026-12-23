<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\People\Post\UsCfpbData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeopleBodyUsCfpbDataEthnicityDetailsEthnicity;

final class EthnicityDetails extends DTO
{
    public PostAccountsAccountPeopleBodyUsCfpbDataEthnicityDetailsEthnicity $ethnicity;

    #[Length(max: 5000)]
    public string $ethnicity_other;
}
