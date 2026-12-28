<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ProcessSetupIntent\Post;

use \SDKRuntime\Models\DTO;

final class ProcessConfig extends DTO
{
    public bool $enable_customer_cancellation;
}
