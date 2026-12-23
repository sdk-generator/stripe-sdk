<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TransactionType;

final class PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsAcssDebitOption1MandateOptions extends DTO
{
    public TransactionType $transaction_type;
}
