<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\PaymentIntentDataSetupFutureUsage;

final class PaymentIntentData extends DTO
{
    public string $description;

    public string|stdClass $metadata;

    public PaymentIntentDataSetupFutureUsage $setup_future_usage;

    public string $statement_descriptor;

    public string $statement_descriptor_suffix;

    public string $transfer_group;
}
