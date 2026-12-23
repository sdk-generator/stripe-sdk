<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\InvoiceSettingCustomField;
use \TypedArray\TypedCollection;

final class PaymentLinksResourceInvoiceSettingsCustomFields extends TypedCollection
{
    protected InvoiceSettingCustomField $type;
}
