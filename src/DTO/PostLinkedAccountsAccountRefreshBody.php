<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostLinkedAccountsAccountRefreshBodyFeatures, StringMap};

final class PostLinkedAccountsAccountRefreshBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostLinkedAccountsAccountRefreshBodyFeatures $features;
}
