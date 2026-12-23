<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostIssuingCardholdersBodyIndividual extends DTO
{
    public PostIssuingCardholdersBodyIndividualCardIssuing $card_issuing;

    public PostIssuingCardholdersBodyIndividualDob $dob;

    public string $first_name;

    public string $last_name;

    public PostIssuingCardholdersBodyIndividualVerification $verification;
}
