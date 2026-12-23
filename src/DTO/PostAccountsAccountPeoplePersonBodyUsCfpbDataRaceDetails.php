<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeoplePersonBodyUsCfpbDataRaceDetailsRace;

final class PostAccountsAccountPeoplePersonBodyUsCfpbDataRaceDetails extends DTO
{
    public PostAccountsAccountPeoplePersonBodyUsCfpbDataRaceDetailsRace $race;

    #[Length(max: 5000)]
    public string $race_other;
}
