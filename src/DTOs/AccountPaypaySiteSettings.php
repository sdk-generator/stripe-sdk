<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type2;

final class AccountPaypaySiteSettings extends DTO
{
    public stdClass $accessible;

    public AccountPaypaySiteInDevelopmentSettings $in_development;

    public AccountPaypaySiteRestrictedSettings $restricted;

    public Type2 $type;
}
