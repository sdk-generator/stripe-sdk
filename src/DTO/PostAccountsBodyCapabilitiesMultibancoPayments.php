<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodyCapabilitiesMultibancoPayments extends DTO
{
    public bool $requested;
}
