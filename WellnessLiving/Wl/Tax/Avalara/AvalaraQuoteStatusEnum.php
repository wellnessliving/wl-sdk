<?php

namespace WellnessLiving\Wl\Tax\Avalara;

/**
 * Statuses of a stored Avalara tax quote.
 *
 * Stored in the `id_
 *
 * The gap between "the business was charged" and "the document was filed with Avalara" is a state of its own
 * ({@link AvalaraQuoteStatusEnum::PAY}) rather than something held in memory between two calls, because a quote that
 * is stuck in it is money WellnessLiving collected and may never remit. The same holds for
 * {@link AvalaraQuoteStatusEnum::VOID_OWE} in the other direction. Both are swept by the reconciler, which is why
 * they can not be merged into their neighbours.
 *
 * Last used ID: 8. The ID 7 was `REJECT`, a quote whose answer failed validation: nothing ever wrote it, so it was
 * removed on 2026-11-03, and the ID is not used again.
 *
 * @method static AvalaraQuoteStatusEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static AvalaraQuoteStatusEnum constantEid(string $s_constant)
 * @method static AvalaraQuoteStatusEnum idEid(int $id)
 * @method static AvalaraQuoteStatusEnum sidEid(string $sid)
 */
class AvalaraQuoteStatusEnum
{
  /**
   * The document is committed in Avalara and will be included in the filing for its period.
   */
  const COMMIT = 3;

  /**
   * The business has been charged and the document still has to be committed in Avalara.
   *
   * The normal state between the payment and the commit of a document that was created uncommitted
   * ({@link AvalaraQuoteStatusEnum::QUOTE}), which is the document of the manual charge form. A document that was
   * committed when it was created ({@link AvalaraQuoteStatusEnum::QUOTE_COMMIT}) moves straight to
   * {@link AvalaraQuoteStatusEnum::COMMIT} when it is paid.
   *
   * The sweep does not queue the commit of a row that stays here: it raises an alarm, and the task is restarted
   * by whoever restarts the tasks that fell out.
   */
  const PAY = 2;

  /**
   * Avalara has calculated the tax, the document is `Saved` there and nothing has been charged yet.
   *
   * The status of the document of the manual charge form, where the tax is shown to the staff member before the
   * charge, so the document can not be committed first. A quote stays here when the payment fails or is never made:
   * the document was never filed, so it is never undone, and nothing is owed on it. A quote may be tied to a
   */
  const QUOTE = 1;

  /**
   * Avalara has calculated the tax, the document is committed there and nothing has been charged yet.
   *
   * The status of the document of a charge made by a task (the renewal of a subscription, an expense), which is
   * committed when it is created, as the ticket says. A quote stays here when the payment fails or is never made,
   * and then it is a filed document with no money behind it: {@link AvalaraCommit::abandonOwe()} owes a void on it
   * once it is too old to be reused and no payment of its purchase is made or on its way. A quote may be tied to a
   */
  const QUOTE_COMMIT = 8;

  /**
   * The document is voided in Avalara and will not be filed.
   */
  const VOID = 5;

  /**
   * The charge has been undone on the WellnessLiving side and the document still has to be voided in Avalara.
   *
   * Written by a full refund, by a manual void of the purchase, and by a late decline that arrives after the
   * document was committed.
   */
  const VOID_OWE = 4;

  /**
   * Avalara refused to void the document, because it belongs to a period that has already been filed.
   *
   * This is an outcome and not a failure to retry: the void can never succeed, so the task does not park and the
   * discrepancy is reported to Finance instead.
   */
  const VOID_REJECT = 6;
}

?>