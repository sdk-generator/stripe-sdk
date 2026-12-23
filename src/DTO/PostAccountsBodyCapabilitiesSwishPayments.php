<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodyCapabilitiesSwishPayments extends DTO
{
    public bool $requested;
}
