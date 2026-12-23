<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Files;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Files\Post\FileLinkData;
use \StripeSDK\Enums\Purpose3;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public string|UploadedFileInterface $file;

    public FileLinkData $file_link_data;

    #[Required]
    public Purpose3 $purpose;
}
