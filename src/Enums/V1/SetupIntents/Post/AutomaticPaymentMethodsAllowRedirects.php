<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\Post;

enum AutomaticPaymentMethodsAllowRedirects: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
