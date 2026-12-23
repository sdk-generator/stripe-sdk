<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceProcessSetupIntentAction extends DTO
{
    #[Length(max: 5000)]
    public string $generated_card;

    public TerminalReaderReaderResourceProcessSetupConfig $process_config;

    #[Required]
    public string|SetupIntent $setup_intent;
}
