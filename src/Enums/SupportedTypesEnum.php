<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - payment_method_options_card_mandate_options.Supported_typesItem
 * - setup_intent_payment_method_options_card_mandate_options.Supported_typesItem
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Mandate_options.Supported_typesItem
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Mandate_options.Supported_typesItem
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Mandate_options.Supported_typesItem
 * - V1.SetupIntents.Post.Payment_method_options.Card.Mandate_options.Supported_typesItem
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Card.Mandate_options.Supported_typesItem
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Mandate_options.Supported_typesItem
 */
enum SupportedTypesEnum: string
{
    case India = 'india';
}
