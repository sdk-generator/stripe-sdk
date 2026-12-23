<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class AccountBacsDebitPaymentsSettings extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $display_name;

    #[Length(max: 5000), NullableField]
    public ?string $service_user_number;
}
