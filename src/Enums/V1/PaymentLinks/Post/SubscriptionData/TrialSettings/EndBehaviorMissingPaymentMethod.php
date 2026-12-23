<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\Post\SubscriptionData\TrialSettings;

enum EndBehaviorMissingPaymentMethod: string
{
    case Cancel = 'cancel';
    case CreateInvoice = 'create_invoice';
    case Pause = 'pause';
}
