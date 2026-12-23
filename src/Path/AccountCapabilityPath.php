<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class AccountCapabilityPath extends UriParams
{
    #[Required, Length(max: 5000)]
    public string $account;

    #[Required]
    public string $capability;
}
