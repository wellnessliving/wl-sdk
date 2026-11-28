<?php

namespace WellnessLiving\Wl\Lead\Stage;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlPrivilegeSid;

/**
 * Reads and sets the lead stage of a client.
 *
 * @method WlModelRequest get() Gets the lead stage of the client.  The current user must be allowed to view the profile of the client, as for the profile page of the client (the privilege to view client profiles and the access to the client), and the client must be one whom the user may see in this business: a client of the business, or a franchise client by the rules of the franchise. A client without a stored stage which is not one of the stages of the business, is in the default stage of the business, and that stage is returned. An empty string is returned only if the business has no stages.  Also tells whether the current user may change the stage of the client.
 * @method WlModelRequest post() Sets the lead stage of the client.  If the client is already in this stage, nothing is changed.  The staff member needs the privilege to change the lead stage ({@link \Wl\Privilege\PrivilegeSid::LEAD_STAGE_CHANGE}). The privilege to manage client profiles does not give it.
 */
class LeadStageUserModel extends WlModelAbstract
{
  /**
   * Whether the current user may change the lead stage of the client.
   *
   * `true` if the user has the privilege to change the lead stage ({@link WlPrivilegeSid::LEAD_STAGE_CHANGE}) in
   * the business, or is an administrator of the client profiles. `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $can_lead_stage_change = false;

  /**
   * Business key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the lead stage.
   *
   * When the stage is set, the stage to move the client into. When the stage is read, the stage the client is in
   * now. A client without a stored stage, or with a stored stage which is not one of the stages of the business, is
   * in the default stage of the business, the same stage as the profile of the client shows. An empty string only if
   * the business has no stages.
   *
   * @get result
   * @post post
   * @var string
   */
  public $k_lead_stage = '';

  /**
   * Key of the client whose stage is read or set.
   *
   * @get get
   * @post get
   * @var string
   */
  public $uid = '';
}

?>