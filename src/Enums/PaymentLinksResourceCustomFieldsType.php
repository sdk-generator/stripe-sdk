<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentLinksResourceCustomFieldsType: string
{
    case Dropdown = 'dropdown';
    case Numeric = 'numeric';
    case Text = 'text';
}
