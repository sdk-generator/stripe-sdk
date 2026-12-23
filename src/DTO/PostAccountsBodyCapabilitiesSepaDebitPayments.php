<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodyCapabilitiesSepaDebitPayments extends DTO
{
    public bool $requested;
}
