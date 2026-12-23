<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodyCapabilitiesUpiPayments extends DTO
{
    public bool $requested;
}
