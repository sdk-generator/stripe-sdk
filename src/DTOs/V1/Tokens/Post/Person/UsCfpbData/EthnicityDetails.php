<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person\UsCfpbData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTokensBodyPersonUsCfpbDataEthnicityDetailsEthnicity;

final class EthnicityDetails extends DTO
{
    public PostTokensBodyPersonUsCfpbDataEthnicityDetailsEthnicity $ethnicity;

    #[Length(max: 5000)]
    public string $ethnicity_other;
}
