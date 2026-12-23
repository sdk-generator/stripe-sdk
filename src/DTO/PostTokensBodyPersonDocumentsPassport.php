<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTokensBodyPersonDocumentsPassportFiles;

final class PostTokensBodyPersonDocumentsPassport extends DTO
{
    public PostTokensBodyPersonDocumentsPassportFiles $files;
}
