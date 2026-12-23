<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TermsOfService: string
{
    case None = 'none';
    case Required = 'required';
}
