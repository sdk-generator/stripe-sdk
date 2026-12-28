<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Individual;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Dob extends DTO
{
    #[Required]
    public int $day;

    #[Required]
    public int $month;

    #[Required]
    public int $year;
}
