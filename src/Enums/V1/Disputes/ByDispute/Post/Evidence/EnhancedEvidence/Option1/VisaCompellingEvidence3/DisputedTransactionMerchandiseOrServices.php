<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Disputes\ByDispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3;

enum DisputedTransactionMerchandiseOrServices: string
{
    case Merchandise = 'merchandise';
    case Services = 'services';
}
