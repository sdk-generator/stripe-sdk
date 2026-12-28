<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ScheduledQueryRun extends DTO
{
    #[Required]
    public int $created;

    #[Required]
    public int $data_load_time;

    public SigmaScheduledQueryRunError $error;

    public ?File $file;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'scheduled_query_run';

    #[Required]
    public int $result_available_until;

    #[Required, Length(max: 100000)]
    public string $sql;

    #[Required, Length(max: 5000)]
    public string $status;

    #[Required, Length(max: 5000)]
    public string $title;
}
