<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionSchedulePhaseConfigurationCollectionMethod: string
{
    case ChargeAutomatically = 'charge_automatically';
    case SendInvoice = 'send_invoice';
}
