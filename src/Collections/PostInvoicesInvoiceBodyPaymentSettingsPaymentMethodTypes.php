<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodTypes extends TypedMap
{
    protected PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodTypesItem $type;
}
