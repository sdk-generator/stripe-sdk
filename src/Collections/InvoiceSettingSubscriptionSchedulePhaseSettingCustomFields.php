<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\InvoiceSettingCustomField;
use \TypedArray\TypedCollection;

final class InvoiceSettingSubscriptionSchedulePhaseSettingCustomFields extends TypedCollection
{
    protected InvoiceSettingCustomField $type;
}
