<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPayments;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPayments\Site\{InDevelopment, Restricted};
use \StripeSDK\Enums\AccountPaypaySiteSettingsType;

final class Site extends DTO
{
    public stdClass $accessible;

    public InDevelopment $in_development;

    public Restricted $restricted;

    public AccountPaypaySiteSettingsType $type;
}
