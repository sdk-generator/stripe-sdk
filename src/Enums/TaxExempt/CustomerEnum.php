<?php

declare(strict_types=1);

namespace StripeSDK\Enums\TaxExempt;

/**
 * Describes the customer's tax exemption status, which is `none`, `exempt`, or `reverse`. When set to `reverse`, invoice and receipt PDFs include the following text: **"Reverse charge"**.
 *
 * Used by:
 * - customer.Tax_exempt
 * - invoice.Customer_tax_exempt
 * - payment_pages_checkout_session_customer_details.Tax_exempt
 */
enum CustomerEnum: string
{
    case Exempt = 'exempt';
    case None = 'none';
    case Reverse = 'reverse';
}
