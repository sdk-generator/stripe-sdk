<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodTypes extends TypedMap
{
    protected PaymentMethodTypes $type;
}
