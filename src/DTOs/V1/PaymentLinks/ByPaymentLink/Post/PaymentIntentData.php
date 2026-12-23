<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage5;

final class PaymentIntentData extends DTO
{
    public string $description;

    public string|stdClass $metadata;

    public SetupFutureUsage5 $setup_future_usage;

    public string $statement_descriptor;

    public string $statement_descriptor_suffix;

    public string $transfer_group;
}
