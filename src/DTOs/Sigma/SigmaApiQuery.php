<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Sigma;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class SigmaApiQuery extends DTO
{
    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'sigma.sigma_api_query';

    #[Required, Length(max: 5000)]
    public string $sql;
}
