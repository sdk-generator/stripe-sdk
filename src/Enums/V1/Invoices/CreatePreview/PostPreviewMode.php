<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\CreatePreview;

enum PostPreviewMode: string
{
    case Next = 'next';
    case Recurring = 'recurring';
}
