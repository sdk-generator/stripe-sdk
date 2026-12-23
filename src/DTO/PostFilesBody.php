<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Purpose3;

final class PostFilesBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public string|UploadedFileInterface $file;

    public PostFilesBodyFileLinkData $file_link_data;

    #[Required]
    public Purpose3 $purpose;
}
