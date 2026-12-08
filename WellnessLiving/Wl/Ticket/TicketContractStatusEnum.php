<?php

namespace WellnessLiving\Wl\Ticket;

/**
 * Status of the contract of a ticket order: the decision on the terms and conditions of the event that the order was
 * sold with.
 */
class TicketContractStatusEnum
{
  /**
   * The buyer agreed to the terms and conditions of the event.
   */
  const AGREE = 1;

  /**
   * The event had no terms and conditions when the order was sold, so there was nothing to agree to.
   */
  const NOT_REQUIRED = 3;

  /**
   * The staff member who made the sale skipped the terms and conditions of the event.
   */
  const SKIP = 2;
}

?>