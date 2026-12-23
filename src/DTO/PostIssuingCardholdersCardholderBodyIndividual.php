<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostIssuingCardholdersCardholderBodyIndividual extends DTO
{
    public PostIssuingCardholdersCardholderBodyIndividualCardIssuing $card_issuing;

    public PostIssuingCardholdersCardholderBodyIndividualDob $dob;

    public string $first_name;

    public string $last_name;

    public PostIssuingCardholdersCardholderBodyIndividualVerification $verification;
}
