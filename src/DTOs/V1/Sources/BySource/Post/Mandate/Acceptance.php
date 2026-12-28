<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post\Mandate;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Sources\BySource\Post\Mandate\Acceptance\{Offline, Online};
use \StripeSDK\Enums\CustomerAcceptanceType;
use \StripeSDK\Enums\V1\Sources\BySource\Post\Mandate\AcceptanceStatus;

final class Acceptance extends DTO
{
    public int $date;

    public string $ip;

    public Offline $offline;

    public Online $online;

    #[Required, Length(max: 5000)]
    public AcceptanceStatus $status;

    #[Length(max: 5000)]
    public CustomerAcceptanceType $type;

    #[Length(max: 5000)]
    public string $user_agent;
}
