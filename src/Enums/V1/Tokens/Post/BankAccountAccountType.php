<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Tokens\Post;

enum BankAccountAccountType: string
{
    case Checking = 'checking';
    case Futsu = 'futsu';
    case Savings = 'savings';
    case Toza = 'toza';
}
