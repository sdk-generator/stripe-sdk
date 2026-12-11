<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Whether the card was present at the point of sale for the authorization.
 *
 * Used by:
 * - issuing.authorization.Card_presence
 * - issuing_card_authorization_controls.Allowed_card_presencesItem
 * - issuing_card_authorization_controls.Blocked_card_presencesItem
 * - issuing_cardholder_authorization_controls.Allowed_card_presencesItem
 * - issuing_cardholder_authorization_controls.Blocked_card_presencesItem
 * - V1.Issuing.Cardholders.Post.Spending_controls.Allowed_card_presencesItem
 * - V1.Issuing.Cardholders.Post.Spending_controls.Blocked_card_presencesItem
 * - V1.Issuing.Cardholders.ByCardholder.Post.Spending_controls.Allowed_card_presencesItem
 * - V1.Issuing.Cardholders.ByCardholder.Post.Spending_controls.Blocked_card_presencesItem
 * - V1.Issuing.Cards.Post.Spending_controls.Allowed_card_presencesItem
 * - V1.Issuing.Cards.Post.Spending_controls.Blocked_card_presencesItem
 * - V1.Issuing.Cards.ByCard.Post.Spending_controls.Allowed_card_presencesItem
 * - and 1 more
 */
enum CardPresenceEnum: string
{
    case NotPresent = 'not_present';
    case Present = 'present';
}
