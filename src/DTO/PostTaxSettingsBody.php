<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTaxSettingsBody extends DTO
{
    public PostTaxSettingsBodyDefaults $defaults;

    public StringMap $expand;

    public PostTaxSettingsBodyHeadOffice $head_office;
}
