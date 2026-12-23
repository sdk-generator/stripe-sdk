<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class MeterEventSummary extends DTO
{
    #[Required]
    public float $aggregated_value;

    #[Required]
    public int $end_time;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required, Length(max: 5000)]
    public string $meter;

    #[Wire('object')]
    public const string OBJECT = 'billing.meter_event_summary';

    #[Required]
    public int $start_time;
}
