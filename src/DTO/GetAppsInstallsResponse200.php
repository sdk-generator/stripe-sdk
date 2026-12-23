<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetAppsInstallsResponse200Data;

final class GetAppsInstallsResponse200 extends DTO
{
    #[Required]
    public GetAppsInstallsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/apps/installs'), Length(max: 5000)]
    public string $url;
}
