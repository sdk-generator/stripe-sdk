<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionsResourceTrialSettingsEndBehaviorMissingPaymentMethod: string
{
    case Cancel = 'cancel';
    case CreateInvoice = 'create_invoice';
    case Pause = 'pause';
}
