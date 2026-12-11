<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Page size of invoice pdf. Options include a4, letter, and auto. If set to auto, page size will be switched to a4 or letter based on customer locale.
 *
 * Used by:
 * - invoice_rendering_pdf.Page_size
 * - V1.Invoices.Post.Rendering.Pdf.Page_size
 * - V1.Invoices.ByInvoice.Post.Rendering.Pdf.Page_size
 */
enum PageSizeEnum: string
{
    case A4 = 'a4';
    case Auto = 'auto';
    case Letter = 'letter';
}
