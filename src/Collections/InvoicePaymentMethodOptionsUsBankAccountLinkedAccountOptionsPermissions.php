<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Permissions;
use \TypedArray\TypedCollection;

final class InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptionsPermissions extends TypedCollection
{
    protected Permissions $type;
}
