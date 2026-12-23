<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CustomerAcceptanceType;

final class CustomerAcceptance extends DTO
{
    public ?int $accepted_at;

    public stdClass $offline;

    public OnlineAcceptance $online;

    #[Required]
    public CustomerAcceptanceType $type;
}
