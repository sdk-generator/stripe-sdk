<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3;

enum DisputedTransactionMerchandiseOrServices: string
{
    case Merchandise = 'merchandise';
    case Services = 'services';
}
