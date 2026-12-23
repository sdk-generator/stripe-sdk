<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{Collect, Type94};

final class PostAccountLinksBody extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account;

    public Collect $collect;

    public PostAccountLinksBodyCollectionOptions $collection_options;

    public StringMap $expand;

    public string $refresh_url;

    public string $return_url;

    #[Required]
    public Type94 $type;
}
