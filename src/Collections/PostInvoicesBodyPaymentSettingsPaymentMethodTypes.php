<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PostInvoicesBodyPaymentSettingsPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostInvoicesBodyPaymentSettingsPaymentMethodTypes extends TypedMap
{
    protected PostInvoicesBodyPaymentSettingsPaymentMethodTypesItem $type;
}
