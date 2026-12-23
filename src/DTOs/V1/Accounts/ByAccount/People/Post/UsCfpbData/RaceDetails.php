<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\People\Post\UsCfpbData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeopleBodyUsCfpbDataRaceDetailsRace;

final class RaceDetails extends DTO
{
    public PostAccountsAccountPeopleBodyUsCfpbDataRaceDetailsRace $race;

    #[Length(max: 5000)]
    public string $race_other;
}
