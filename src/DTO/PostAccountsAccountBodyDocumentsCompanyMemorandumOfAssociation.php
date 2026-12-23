<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostAccountsAccountBodyDocumentsCompanyMemorandumOfAssociation extends DTO
{
    public StringMap $files;
}
