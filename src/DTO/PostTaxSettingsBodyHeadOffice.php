<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostTaxSettingsBodyHeadOffice extends DTO
{
    #[Required]
    public PostTaxSettingsBodyHeadOfficeAddress $address;
}
