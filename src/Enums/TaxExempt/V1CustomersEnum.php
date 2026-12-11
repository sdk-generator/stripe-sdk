<?php

declare(strict_types=1);

namespace StripeSDK\Enums\TaxExempt;

/**
 * The customer's tax exemption. One of `none`, `exempt`, or `reverse`.
 *
 * Used by:
 * - V1.Customers.Post.Tax_exempt
 * - V1.Customers.ByCustomer.Post.Tax_exempt
 * - V1.Invoices.CreatePreview.Post.Customer_details.Tax_exempt
 */
enum V1CustomersEnum: string
{
    case Empty_ = '';
    case Exempt = 'exempt';
    case None = 'none';
    case Reverse = 'reverse';
}
