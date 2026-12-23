<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CollectionMethod2;

final class PaymentMethodOptionsUsBankAccountMandateOptions extends DTO
{
    public CollectionMethod2 $collection_method;
}
