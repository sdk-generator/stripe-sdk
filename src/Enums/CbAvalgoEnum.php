<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Three_d_secure.Network_options.Cartes_bancaires.Cb_avalgo
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Three_d_secure.Network_options.Cartes_bancaires.Cb_avalgo
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Three_d_secure.Network_options.Cartes_bancaires.Cb_avalgo
 * - V1.SetupIntents.Post.Payment_method_options.Card.Three_d_secure.Network_options.Cartes_bancaires.Cb_avalgo
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Card.Three_d_secure.Network_options.Cartes_bancaires.Cb_avalgo
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Three_d_secure.Network_options.Cartes_bancaires.Cb_avalgo
 */
enum CbAvalgoEnum: string
{
    case Value0 = '0';
    case Value1 = '1';
    case Value2 = '2';
    case Value3 = '3';
    case Value4 = '4';
    case A = 'A';
}
