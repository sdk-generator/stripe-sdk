<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class IssuingCardholderIndividualDob extends DTO
{
    public ?int $day;

    public ?int $month;

    public ?int $year;
}
