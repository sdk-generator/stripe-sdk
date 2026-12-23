<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTokensBodyPersonUsCfpbDataRaceDetailsRace;

final class PostTokensBodyPersonUsCfpbDataRaceDetails extends DTO
{
    public PostTokensBodyPersonUsCfpbDataRaceDetailsRace $race;

    #[Length(max: 5000)]
    public string $race_other;
}
