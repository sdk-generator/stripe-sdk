<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CollectionMethod;

/**
 * Used by:
 * - V1.PaymentIntents.Post.Payment_method_options.Us_bank_account.Mandate_options.Collection_method
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Us_bank_account.Mandate_options.Collection_method
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Us_bank_account.Mandate_options.Collection_method
 * - V1.SetupIntents.Post.Payment_method_options.Us_bank_account.Mandate_options.Collection_method
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Us_bank_account.Mandate_options.Collection_method
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Us_bank_account.Mandate_options.Collection_method
 */
enum MandateOptionsEnum: string
{
    case Empty_ = '';
    case Paper = 'paper';
}
