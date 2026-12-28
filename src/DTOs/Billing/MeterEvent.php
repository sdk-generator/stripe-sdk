<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class MeterEvent extends DTO
{
    #[Required]
    public int $created;

    #[Required, Length(max: 100)]
    public string $event_name;

    #[Required, Length(max: 5000)]
    public string $identifier;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'billing.meter_event';

    #[Required]
    public StringMap $payload;

    #[Required]
    public int $timestamp;
}
