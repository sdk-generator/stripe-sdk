<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountLinks;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\AccountLinks\Post\CollectionOptions;
use \StripeSDK\Enums\V1\AccountLinks\{PostCollect, PostType};

final class Post extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account;

    public PostCollect $collect;

    public CollectionOptions $collection_options;

    public StringMap $expand;

    public string $refresh_url;

    public string $return_url;

    #[Required]
    public PostType $type;
}
