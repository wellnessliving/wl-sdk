<?php

namespace WellnessLiving\Wl;

/**
 * A list of report favorite types.
 */
class RsReportFavoriteSid
{
  /**
   * Saved reports.
   *
   * `rs_report_favorite.i_id` contains `k_report_save`.
   */
  const SAVE = 2;

  /**
   * Saved new generation reports.
   *
   * `rs_report_favorite.i_id` contains `k_report_save`.
   */
  const SAVE_NEW_GENERATION = 4;

  /**
   * System reports.
   *
   * `rs_report_favorite.i_id` contains `id_report`.
   */
  const SYSTEM = 1;

  /**
   * System new generation reports.
   *
   * `rs_report_favorite.i_
   */
  const SYSTEM_NEW_GENERATION = 3;
}

?>