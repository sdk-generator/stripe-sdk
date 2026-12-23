<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SubscriptionsTrialsResourceCurrentTrial extends DTO
{
    #[Required]
    public int $end_date;

    #[Required]
    public int $start_date;

    #[Required, Length(max: 5000)]
    public string $trial_offer;
}
