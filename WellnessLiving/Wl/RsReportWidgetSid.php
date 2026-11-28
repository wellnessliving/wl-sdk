<?php

namespace WellnessLiving\Wl;

use WellnessLiving\Wl\Report\WlReportPageSid;
use WellnessLiving\Wl\Report\WlReportSid;

/**
 * Report widgets.
 */
class RsReportWidgetSid
{
  /**
   * A dynamic collection of reports.
   *
   * `rs_report_dashboard_widget.i_report_widget` contains `k_dynamic_collection` - primary key
   */
  const DYNAMIC = 4;

  /**
   * Report controllers of the new report generation.
   *
   * `rs_report_dashboard_widget.i_report_widget` contains `k_report_save`.
   */
  const GENERATOR_REPORT_SAVE = 6;

  /**
   * Report controllers of the new report generation.
   *
   * `rs_report_dashboard_widget.i_report_widget` contains `cid_controller`.
   */
  const GENERATOR_REPORT_SYSTEM = 5;

  /**
   * A predefined collection of reports.
   *
   * `rs_report_dashboard_widget.i_report_widget` contains `id_report_page` - one of {@link WlReportPageSid}
   * constants.
   */
  const PAGE = 3;

  /**
   * Saved reports.
   *
   * `rs_report_dashboard_widget.i_report_widget` contains `k_report_save`.
   */
  const SAVE = 2;

  /**
   * System individual reports.
   *
   * `rs_report_dashboard_widget.i_report_widget` contains `id_report` - one of {@link WlReportSid} constants.
   */
  const SYSTEM = 1;
}

?>