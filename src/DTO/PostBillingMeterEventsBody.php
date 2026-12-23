<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingMeterEventsBody extends DTO
{
    #[Required, Length(max: 100)]
    public string $event_name;

    public StringMap $expand;

    #[Length(max: 100)]
    public string $identifier;

    #[Required]
    public StringMap $payload;

    public int $timestamp;
}
