<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesCheckoutSessionCustomFieldsType: string
{
    case Dropdown = 'dropdown';
    case Numeric = 'numeric';
    case Text = 'text';
}
