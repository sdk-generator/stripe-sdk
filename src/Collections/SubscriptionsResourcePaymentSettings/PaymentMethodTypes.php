<?php
declare(strict_types=1);

namespace StripeSDK\Collections\SubscriptionsResourcePaymentSettings;

use \StripeSDK\Enums\InvoicesPaymentSettingsPaymentMethodTypes;
use \TypedArray\TypedCollection;

final class PaymentMethodTypes extends TypedCollection
{
    protected InvoicesPaymentSettingsPaymentMethodTypes $type;
}
