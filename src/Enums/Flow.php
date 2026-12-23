<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Flow: string
{
    case CodeVerification = 'code_verification';
    case None = 'none';
    case Receiver = 'receiver';
    case Redirect = 'redirect';
}
