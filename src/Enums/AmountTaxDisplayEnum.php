<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - V1.Checkout.Sessions.Post.Invoice_creation.Invoice_data.Rendering_options.Amount_tax_display
 * - V1.Customers.Post.Invoice_settings.Rendering_options.Amount_tax_display
 * - V1.Customers.ByCustomer.Post.Invoice_settings.Rendering_options.Amount_tax_display
 * - V1.Invoices.Post.Rendering.Amount_tax_display
 * - V1.Invoices.ByInvoice.Post.Rendering.Amount_tax_display
 * - V1.PaymentLinks.Post.Invoice_creation.Invoice_data.Rendering_options.Amount_tax_display
 * - V1.PaymentLinks.ByPaymentLink.Post.Invoice_creation.Invoice_data.Rendering_options.Amount_tax_display
 */
enum AmountTaxDisplayEnum: string
{
    case Empty_ = '';
    case ExcludeTax = 'exclude_tax';
    case IncludeInclusiveTax = 'include_inclusive_tax';
}
