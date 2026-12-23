<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\InvoicesPaymentSettingsPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodTypes extends TypedMap
{
    protected InvoicesPaymentSettingsPaymentMethodTypesItem $type;
}
