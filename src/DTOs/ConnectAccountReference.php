<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type18;

final class ConnectAccountReference extends DTO
{
    public string|Account $account;

    #[Required]
    public Type18 $type;
}
