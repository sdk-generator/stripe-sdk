<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\File;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\FileLinksData;

final class Links extends DTO
{
    #[Required]
    public FileLinksData $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/file_links'), Length(max: 5000)]
    public string $url;
}
