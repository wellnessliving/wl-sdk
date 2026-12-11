<?php

namespace WellnessLiving\Wl\Business\Account\Invoice;

/**
 * The note under the item of a line of the invoice that says why the line costs what it does.
 *
 * Set by {@link InvoiceLineRule::line()}; a line that needs no note has none (`null`).
 *
 * @method static InvoiceNoteEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static InvoiceNoteEnum constantEid(string $s_constant)
 * @method static InvoiceNoteEnum idEid(int $id)
 * @method static InvoiceNoteEnum sidEid(string $sid)
 */
class InvoiceNoteEnum
{
  /**
   * The plan is included: it is priced $0.00 and is not a trial.
   *
   * @title Included with your plan
   */
  const INCLUDED = 4;

  /**
   * The subscription was skipped.
   *
   * @title Skipped payment
   */
  const SKIP = 1;

  /**
   * The plan is a trial plan priced $0.00.
   *
   * @title Free trial
   */
  const TRIAL = 3;

  /**
   * The own trial of the add-on runs on the billing date. The line carries the date it ends.
   *
   * @title Free trial, ends
   */
  const TRIAL_END = 2;
}

?>