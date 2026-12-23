<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTokensBodyPersonDocumentsPassportFiles;

final class Passport extends DTO
{
    public PostTokensBodyPersonDocumentsPassportFiles $files;
}
