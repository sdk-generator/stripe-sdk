<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentBodyPaymentMethodDataKlarnaDob extends DTO
{
    #[Required]
    public int $day;

    #[Required]
    public int $month;

    #[Required]
    public int $year;
}
