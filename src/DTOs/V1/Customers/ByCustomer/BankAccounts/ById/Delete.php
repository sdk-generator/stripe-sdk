<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\ById;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Delete extends DTO
{
    public StringMap $expand;
}
