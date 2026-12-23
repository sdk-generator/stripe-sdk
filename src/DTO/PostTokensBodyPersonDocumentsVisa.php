<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTokensBodyPersonDocumentsVisaFiles;

final class PostTokensBodyPersonDocumentsVisa extends DTO
{
    public PostTokensBodyPersonDocumentsVisaFiles $files;
}
