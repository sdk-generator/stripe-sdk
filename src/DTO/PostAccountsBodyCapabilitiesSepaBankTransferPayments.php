<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodyCapabilitiesSepaBankTransferPayments extends DTO
{
    public bool $requested;
}
