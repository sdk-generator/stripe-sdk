<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class CardIssuingAccountTermsOfService extends DTO
{
    public ?int $date;

    #[Length(max: 5000), NullableField]
    public ?string $ip;

    #[Length(max: 5000)]
    public string $user_agent;
}
