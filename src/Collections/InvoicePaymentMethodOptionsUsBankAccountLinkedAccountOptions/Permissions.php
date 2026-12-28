<?php
declare(strict_types=1);

namespace StripeSDK\Collections\InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptions;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPermissions;
use \TypedArray\TypedCollection;

final class Permissions extends TypedCollection
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPermissions $type;
}
