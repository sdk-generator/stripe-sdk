<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsPersonBodyUsCfpbDataEthnicityDetailsEthnicity;

final class PostAccountsAccountPersonsPersonBodyUsCfpbDataEthnicityDetails extends DTO
{
    public PostAccountsAccountPersonsPersonBodyUsCfpbDataEthnicityDetailsEthnicity $ethnicity;

    #[Length(max: 5000)]
    public string $ethnicity_other;
}
