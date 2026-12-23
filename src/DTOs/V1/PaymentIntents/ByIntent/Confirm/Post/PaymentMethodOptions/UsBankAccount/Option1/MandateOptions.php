<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CollectionMethod3;

final class MandateOptions extends DTO
{
    public CollectionMethod3 $collection_method;
}
