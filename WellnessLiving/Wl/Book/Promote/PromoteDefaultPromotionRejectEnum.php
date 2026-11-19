<?php

namespace WellnessLiving\Wl\Book\Promote;

/**
 * Reasons why the Default Purchase Option of a service cannot be sold when a wait-listed client is promoted.
 *
 * Last used ID: 19.
 */
class PromoteDefaultPromotionRejectEnum
{
  /**
   * The class, event or service is not sold to clients through online purchase options.
   */
  const CLIENT_PURCHASE_OFF = 1;

  /**
   * The client type or member group of the client is not allowed to buy the Default Purchase Option.
   */
  const CLIENT_RESTRICTED = 2;

  /**
   * The Default Purchase Option is a component of a package and cannot be sold alone.
   */
  const COMPONENT = 3;

  /**
   * The Default Purchase Option has a contract, and the business does not let clients use a pass with an unsigned
   * contract, so the pass bought now could not pay for the visit.
   */
  const CONTRACT_UNSIGNED = 4;

  /**
   * The Default Purchase Option would be already expired on the date of the visit.
   */
  const DATE_END = 5;

  /**
   * The Default Purchase Option would not be started yet on the date of the visit.
   */
  const DATE_START = 6;

  /**
   * The Default Purchase Option can be bought only directly, not while booking.
   */
  const DIRECT_BUY_ONLY = 7;

  /**
   * The service sells drop-ins, so the drop-in is charged instead.
   */
  const DROP_IN_SOLD = 8;

  /**
   * The Default Purchase Option is introductory and the client is not a new client.
   */
  const INTRODUCTORY = 9;

  /**
   * The client has already reached the purchase quantity limit of the Default Purchase Option.
   */
  const LIMIT_QUANTITY = 10;

  /**
   * The Default Purchase Option is not available at the location of the session.
   */
  const LOCATION = 11;

  /**
   * The Default Purchase Option cannot pay for this class or event.
   */
  const NOT_LINKED = 12;

  /**
   * The Default Purchase Option is not published at the moment.
   */
  const NOT_PUBLISHED = 13;

  /**
   * The Default Purchase Option is not a single-session pass.
   */
  const NOT_SINGLE_VISIT = 14;

  /**
   * The service has no usable Default Purchase Option.
   */
  const NO_DEFAULT = 15;

  /**
   * Charging the Default Purchase Option on promotion is turned off.
   */
  const POLICY_OFF = 16;

  /**
   * The Default Purchase Option renews or converts, but clients cannot control the renewal.
   */
  const RENEW_NO_CLIENT_CONTROL = 17;

  /**
   * The Default Purchase Option is not sold online to clients.
   */
  const STAFF_ONLY = 18;

  /**
   * The Default Purchase Option is terminated.
   */
  const TERMINATED = 19;
}

?>