<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SourceType: string
{
    case BankAccount = 'bank_account';
    case Card = 'card';
    case Fpx = 'fpx';
}
