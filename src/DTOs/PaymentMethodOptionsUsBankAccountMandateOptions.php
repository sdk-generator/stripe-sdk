<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsUsBankAccountMandateOptionsCollectionMethod;

final class PaymentMethodOptionsUsBankAccountMandateOptions extends DTO
{
    public PaymentMethodOptionsUsBankAccountMandateOptionsCollectionMethod $collection_method;
}
