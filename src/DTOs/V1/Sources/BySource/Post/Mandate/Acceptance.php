<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post\Mandate;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Sources\BySource\Post\Mandate\Acceptance\{Offline, Online};
use \StripeSDK\Enums\{Status62, Type23};

final class Acceptance extends DTO
{
    public int $date;

    public string $ip;

    public Offline $offline;

    public Online $online;

    #[Required, Length(max: 5000)]
    public Status62 $status;

    #[Length(max: 5000)]
    public Type23 $type;

    #[Length(max: 5000)]
    public string $user_agent;
}
