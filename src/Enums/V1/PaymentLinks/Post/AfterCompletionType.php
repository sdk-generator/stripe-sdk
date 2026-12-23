<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\Post;

enum AfterCompletionType: string
{
    case HostedConfirmation = 'hosted_confirmation';
    case Redirect = 'redirect';
}
