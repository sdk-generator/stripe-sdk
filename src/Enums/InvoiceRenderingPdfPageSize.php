<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InvoiceRenderingPdfPageSize: string
{
    case A4 = 'a4';
    case Auto = 'auto';
    case Letter = 'letter';
}
