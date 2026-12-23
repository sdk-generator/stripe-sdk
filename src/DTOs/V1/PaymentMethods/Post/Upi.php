<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentMethods\Post\Upi\MandateOptions;

final class Upi extends DTO
{
    public MandateOptions $mandate_options;
}
