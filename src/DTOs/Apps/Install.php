<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Apps;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;
use \StripeSDK\DTOs\AppServiceResourceInstallContentSecurityPolicy;
use \StripeSDK\Enums\Apps\{InstallChannel, InstallStatus};

final class Install extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account;

    #[Required, Length(max: 5000)]
    public string $app;

    #[Required]
    public bool $approval_required;

    #[Length(max: 5000), NullableField]
    public ?string $auth_code;

    #[Required]
    public InstallChannel $channel;

    #[Required]
    public AppServiceResourceInstallContentSecurityPolicy $content_security_policy_granted;

    #[Required]
    public AppServiceResourceInstallContentSecurityPolicy $content_security_policy_pending;

    #[Required]
    public int $created;

    #[Length(max: 5000), NullableField]
    public ?string $created_by;

    #[Required]
    public Strings $endpoints_granted;

    #[Required]
    public Strings $endpoints_pending;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'apps.install';

    #[Required]
    public Strings $permissions_granted;

    #[Required]
    public Strings $permissions_pending;

    #[Required]
    public InstallStatus $status;
}
