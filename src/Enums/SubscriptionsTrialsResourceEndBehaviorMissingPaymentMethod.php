<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionsTrialsResourceEndBehaviorMissingPaymentMethod: string
{
    case Cancel = 'cancel';
    case CreateInvoice = 'create_invoice';
    case Pause = 'pause';
}
