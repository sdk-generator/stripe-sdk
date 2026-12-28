<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person\UsCfpbData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Tokens\Post\Person\UsCfpbData\EthnicityDetails\Ethnicity;

final class EthnicityDetails extends DTO
{
    public Ethnicity $ethnicity;

    #[Length(max: 5000)]
    public string $ethnicity_other;
}
