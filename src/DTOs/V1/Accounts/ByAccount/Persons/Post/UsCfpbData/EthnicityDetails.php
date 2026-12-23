<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post\UsCfpbData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsBodyUsCfpbDataEthnicityDetailsEthnicity;

final class EthnicityDetails extends DTO
{
    public PostAccountsAccountPersonsBodyUsCfpbDataEthnicityDetailsEthnicity $ethnicity;

    #[Length(max: 5000)]
    public string $ethnicity_other;
}
