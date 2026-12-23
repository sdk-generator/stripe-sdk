<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundPayments\ById\ReturnModel\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Code11;

final class ReturnedDetails extends DTO
{
    public Code11 $code;
}
