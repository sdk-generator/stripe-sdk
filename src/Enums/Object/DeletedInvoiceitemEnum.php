<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - deleted_invoiceitem.Object
 * - invoiceitem.Object
 */
enum DeletedInvoiceitemEnum: string
{
    case Invoiceitem = 'invoiceitem';
}
