<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{TerminalReaderReaderResourceReaderActionStatus, TerminalReaderReaderResourceReaderActionType};

final class TerminalReaderReaderResourceReaderAction extends DTO
{
    public ?ApiErrors $api_error;

    public TerminalReaderReaderResourceCollectInputsAction $collect_inputs;

    public TerminalReaderReaderResourceCollectPaymentMethodAction $collect_payment_method;

    public TerminalReaderReaderResourceConfirmPaymentIntentAction $confirm_payment_intent;

    #[Length(max: 5000), NullableField]
    public ?string $failure_code;

    #[Length(max: 5000), NullableField]
    public ?string $failure_message;

    public TerminalReaderReaderResourcePrintContent $print_content;

    public TerminalReaderReaderResourceProcessPaymentIntentAction $process_payment_intent;

    public TerminalReaderReaderResourceProcessSetupIntentAction $process_setup_intent;

    public TerminalReaderReaderResourceRefundPaymentAction $refund_payment;

    public TerminalReaderReaderResourceSetReaderDisplayAction $set_reader_display;

    #[Required]
    public TerminalReaderReaderResourceReaderActionStatus $status;

    #[Required]
    public TerminalReaderReaderResourceReaderActionType $type;
}
