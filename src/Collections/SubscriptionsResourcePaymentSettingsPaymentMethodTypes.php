<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\InvoicesPaymentSettingsPaymentMethodTypesItem;
use \TypedArray\TypedCollection;

final class SubscriptionsResourcePaymentSettingsPaymentMethodTypes extends TypedCollection
{
    protected InvoicesPaymentSettingsPaymentMethodTypesItem $type;
}
