<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status15: string
{
    case NotQualified = 'not_qualified';
    case Qualified = 'qualified';
    case RequiresAction = 'requires_action';
}
