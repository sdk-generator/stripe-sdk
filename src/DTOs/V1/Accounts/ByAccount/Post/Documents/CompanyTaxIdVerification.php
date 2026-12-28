<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class CompanyTaxIdVerification extends DTO
{
    public StringMap $files;
}
