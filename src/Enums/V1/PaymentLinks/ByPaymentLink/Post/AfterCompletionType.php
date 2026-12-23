<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post;

enum AfterCompletionType: string
{
    case HostedConfirmation = 'hosted_confirmation';
    case Redirect = 'redirect';
}
