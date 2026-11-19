<?php

namespace WellnessLiving\Studio\Repository\Vcs;

/**
 * Outcomes of comparing a promotion's destination branch against its source branch.
 *
 * Determines how the destination's ref may be moved onto the source's tip, and whether doing
 * so discards anything. Derived from a comparison by
 */
class VcsRefUpdateSid
{
  /**
   * The destination carries no commits the source lacks, so it is an ancestor of the source
   * or identical to it, and the ref moves forward without discarding anything.
   */
  const FAST_FORWARD = 1;

  /**
   * The destination carries commits the source lacks, and at least one of them changes a
   * file. Moving the ref stops that work being deployed, so it requires explicit permission.
   */
  const REWIND_CONTENT = 3;

  /**
   * The destination carries commits the source lacks, but none of them changes a file.
   * Moving the ref discards bookkeeping commits only - the same tolerance
   */
  const REWIND_EMPTY = 2;
}

?>