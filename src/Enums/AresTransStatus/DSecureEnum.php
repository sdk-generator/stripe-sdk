<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AresTransStatus;

/**
 * Used by:
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Three_d_secure.Ares_trans_status
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Three_d_secure.Ares_trans_status
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Three_d_secure.Ares_trans_status
 * - V1.SetupIntents.Post.Payment_method_options.Card.Three_d_secure.Ares_trans_status
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Card.Three_d_secure.Ares_trans_status
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Three_d_secure.Ares_trans_status
 */
enum DSecureEnum: string
{
    case A = 'A';
    case C = 'C';
    case I = 'I';
    case N = 'N';
    case R = 'R';
    case U = 'U';
    case Y = 'Y';
}
