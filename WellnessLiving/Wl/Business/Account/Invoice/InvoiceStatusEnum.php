<?php

namespace WellnessLiving\Wl\Business\Account\Invoice;

/**
 * Status of a bill of WellnessLiving, as the invoice shows it.
 *
 * The first five cases are the statuses of Requirement 10 of WL-97139; the
 * others are the statuses that today's Payment History shows besides them (Requirement 13) and that the invoice maps to
 * the amounts of its status (Requirement 90).
 *
 * @method static InvoiceStatusEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static InvoiceStatusEnum constantEid(string $s_constant)
 * @method static InvoiceStatusEnum idEid(int $id)
 * @method static InvoiceStatusEnum sidEid(string $sid)
 */
class InvoiceStatusEnum
{
  /**
   * The authorization of the card failed.
   *
   * Amounts are read as {@link InvoiceStatusEnum::FAILED}.
   *
   * @title Authorization error
   */
  const AUTHORIZE_ERROR = 9;

  /**
   * Declined, or no billing method on file.
   *
   * @title Failed
   */
  const FAILED = 2;

  /**
   * Charged, charged on a re-attempt, or marked paid by WellnessLiving staff.
   *
   * @title Paid
   */
  const PAID = 1;

  /**
   * Being charged.
   *
   * @title Pending
   */
  const PENDING = 3;

  /**
   * The charge is being processed.
   *
   * Amounts are read as {@link InvoiceStatusEnum::PENDING}.
   *
   * @title Processing
   */
  const PROCESSING = 6;

  /**
   * Charged, and the whole amount was refunded.
   *
   * Amounts are read as {@link InvoiceStatusEnum::PAID}: the invoice shows no refund rows.
   *
   * @title Refunded
   */
  const REFUNDED = 10;

  /**
   * Charged, and part of the amount was refunded.
   *
   * Amounts are read as {@link InvoiceStatusEnum::PAID}: the invoice shows no refund rows.
   *
   * @title Partially refunded
   */
  const REFUNDED_PARTIAL = 11;

  /**
   * Every subscription of the bill was skipped.
   *
   * @title Skipped payment
   */
  const SKIPPED = 4;

  /**
   * The charge was voided.
   *
   * Amounts are read as {@link InvoiceStatusEnum::FAILED}.
   *
   * @title Voided
   */
  const VOIDED = 8;

  /**
   * The charge waits for the settlement.
   *
   * Amounts are read as {@link InvoiceStatusEnum::PENDING}.
   *
   * @title Waiting for settlement
   */
  const WAIT = 7;

  /**
   * Stored as paid but charging nothing: a forgiven "Clear Balance".
   *
   * @title Waived
   */
  const WAIVED = 5;
}

?>