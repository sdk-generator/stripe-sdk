<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountInvoicesSettingsHostedPaymentMethodSave: string
{
    case Always = 'always';
    case NeverModel = 'never';
    case Offer = 'offer';
}
