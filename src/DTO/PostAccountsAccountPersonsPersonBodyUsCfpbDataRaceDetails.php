<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsPersonBodyUsCfpbDataRaceDetailsRace;

final class PostAccountsAccountPersonsPersonBodyUsCfpbDataRaceDetails extends DTO
{
    public PostAccountsAccountPersonsPersonBodyUsCfpbDataRaceDetailsRace $race;

    #[Length(max: 5000)]
    public string $race_other;
}
