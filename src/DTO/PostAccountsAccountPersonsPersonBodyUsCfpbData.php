<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPersonsPersonBodyUsCfpbData extends DTO
{
    public PostAccountsAccountPersonsPersonBodyUsCfpbDataEthnicityDetails $ethnicity_details;

    public PostAccountsAccountPersonsPersonBodyUsCfpbDataRaceDetails $race_details;

    #[Length(max: 5000)]
    public string $self_identified_gender;
}
