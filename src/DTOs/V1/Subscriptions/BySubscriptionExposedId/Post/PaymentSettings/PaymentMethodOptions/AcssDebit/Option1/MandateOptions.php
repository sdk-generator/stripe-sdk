<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\AcssDebit\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\AcssDebit\Option1\MandateOptionsTransactionType;

final class MandateOptions extends DTO
{
    public MandateOptionsTransactionType $transaction_type;
}
