<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodyCapabilitiesCryptoPayments extends DTO
{
    public bool $requested;
}
