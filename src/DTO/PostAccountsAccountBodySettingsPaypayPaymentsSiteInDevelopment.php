<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodySettingsPaypayPaymentsSiteInDevelopment extends DTO
{
    #[Required, Length(max: 5000)]
    public string $password;

    #[Length(max: 5000)]
    public string $username;
}
