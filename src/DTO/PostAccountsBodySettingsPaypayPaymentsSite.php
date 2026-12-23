<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type2;

final class PostAccountsBodySettingsPaypayPaymentsSite extends DTO
{
    public stdClass $accessible;

    public PostAccountsBodySettingsPaypayPaymentsSiteInDevelopment $in_development;

    public PostAccountsBodySettingsPaypayPaymentsSiteRestricted $restricted;

    public Type2 $type;
}
