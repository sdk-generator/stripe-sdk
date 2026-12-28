<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentLinksResourceAfterCompletionType: string
{
    case HostedConfirmation = 'hosted_confirmation';
    case Redirect = 'redirect';
}
