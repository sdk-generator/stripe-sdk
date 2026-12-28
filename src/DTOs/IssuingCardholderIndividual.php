<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingCardholderIndividual extends DTO
{
    public ?IssuingCardholderCardIssuing $card_issuing;

    public ?IssuingCardholderIndividualDob $dob;

    #[Length(max: 5000), NullableField]
    public ?string $first_name;

    #[Length(max: 5000), NullableField]
    public ?string $last_name;

    public ?IssuingCardholderVerification $verification;
}
