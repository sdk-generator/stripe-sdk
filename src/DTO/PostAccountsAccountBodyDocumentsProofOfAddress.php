<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostAccountsAccountBodyDocumentsProofOfAddress extends DTO
{
    public StringMap $files;
}
