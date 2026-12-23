<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingNetworkTokenNetworkDataType: string
{
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
