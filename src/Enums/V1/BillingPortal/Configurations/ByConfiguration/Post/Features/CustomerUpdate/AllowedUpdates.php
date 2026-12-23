<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\CustomerUpdate;

enum AllowedUpdates: string
{
    case Address = 'address';
    case Email = 'email';
    case Name = 'name';
    case Phone = 'phone';
    case Shipping = 'shipping';
    case TaxId = 'tax_id';
}
