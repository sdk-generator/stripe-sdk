<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type2;

final class PostAccountsAccountBodySettingsPaypayPaymentsSite extends DTO
{
    public stdClass $accessible;

    public PostAccountsAccountBodySettingsPaypayPaymentsSiteInDevelopment $in_development;

    public PostAccountsAccountBodySettingsPaypayPaymentsSiteRestricted $restricted;

    public Type2 $type;
}
