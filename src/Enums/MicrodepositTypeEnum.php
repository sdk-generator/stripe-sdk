<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The type of the microdeposit sent to the customer. Used to distinguish between different verification methods.
 *
 * Used by:
 * - payment_intent_next_action_verify_with_microdeposits.Microdeposit_type
 * - setup_intent_next_action_verify_with_microdeposits.Microdeposit_type
 */
enum MicrodepositTypeEnum: string
{
    case Amounts = 'amounts';
    case DescriptorCode = 'descriptor_code';
}
