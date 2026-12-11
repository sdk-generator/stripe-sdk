<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Action;

/**
 * Used by:
 * - V1.Invoices.Post.From_invoice.Action
 */
enum FromInvoiceEnum: string
{
    case Revision = 'revision';
}
