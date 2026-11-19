<?php

namespace WellnessLiving\Wl\Lead\Stage;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Reads and saves the setting "Lead stages are managed by" of an Enterprise Headquarters.
 *
 * @method WlModelRequest get() Returns the setting "Lead stages are managed by".  The setting tells who manages the lead stages of the locations of the Enterprise that received a push of the lead stages: each location or the Enterprise Headquarters. It is visible to every staff member who can open the Leads settings and to every staff member who can manage the business.
 * @method WlModelRequest post() Saves the setting "Lead stages are managed by".  Changing the setting takes effect at every location that received a push of the lead stages, and no new push is needed. The change is written to the Edit Log of the business. Only a staff member who can manage the business settings can change the setting.
 */
class LeadStageManagerModel extends WlModelAbstract
{
  /**
   * Who manages the lead stages of the locations of the Enterprise. One of {@link LeadStageManagerSid} constants.
   *
   * {@link LeadStageManagerSid::EACH_LOCATION} by default.
   *
   * @get result
   * @post post
   * @var int
   */
  public $id_lead_stage_manager = 1;

  /**
   * Key of the Enterprise Headquarters business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';
}

?>