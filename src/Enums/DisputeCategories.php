<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DisputeCategories: string
{
    case Fraudulent = 'fraudulent';
    case ProductNotReceived = 'product_not_received';
}
