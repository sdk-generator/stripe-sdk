<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\MandateUsBankAccountCollectionMethod;

final class PaymentMethodOptionsUsBankAccountMandateOptions extends DTO
{
    public MandateUsBankAccountCollectionMethod $collection_method;
}
