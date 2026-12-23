<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPayments\Site;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InDevelopment extends DTO
{
    #[Required, Length(max: 5000)]
    public string $password;

    #[Length(max: 5000)]
    public string $username;
}
