<?php

namespace WellnessLiving\Wl\Staff\Passkey;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Activity of the passkeys of the staff members of a business: the additions and the removals, the newest first.
 *
 *  The list is for the staff members who may manage the passkeys,
 * see {@link PasskeyListModel}, and it does not depend on whether passkey sign-in is enabled for the business.
 *
 * @method WlModelRequest get() Lists the additions and the removals of the passkeys of the business.  The list is paged: a page holds {@link \Wl\Staff\Passkey\PasskeyActivityApi::PAGE_SIZE} events, and the page with the number {@link \Wl\Staff\Passkey\PasskeyActivityApi::$i_page} is returned, the newest events first. The events are those of the passkeys that were registered in the business, whoever made the change and wherever it was made.
 */
class PasskeyActivityModel extends WlModelAbstract
{
  /**
   * Events of the requested page, the newest first.
   *
   * <dl>
   *   <dt>string `dtu_date`</dt>
   *   <dd>Date and time of the event, in UTC.</dd>
   * 
   *   <dt>bool `is_add`</dt>
   *   <dd>`true` if the passkey was added, `false` if it was removed.</dd>
   * 
   *   <dt>string `k_passkey_credential`</dt>
   *   <dd>Passkey key. </dd>
   * 
   *   <dt>string `text_actor`</dt>
   *   <dd>Full name of the user who made the change. An empty string if the user is not known any more.</dd>
   * 
   *   <dt>string `text_device`</dt>
   *   <dd>Name of the passkey at the moment of the event.</dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>Full name of the staff member whose passkey was changed.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>Key of the staff member whose passkey was changed. </dd>
   * 
   *   <dt>string `uid_actor`</dt>
   *   <dd>Key of the user who made the change. </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_activity = [];

  /**
   * Number of the events of the business, the page not applied.
   *
   * `0` while the
   * business has no events.
   *
   * @get result
   * @var int
   */
  public $i_count = 0;

  /**
   * Number of the page to return, `1` for the first one.
   *
   * A page beyond the end of the list is empty, while {@link PasskeyActivityModel::$i_count} still tells how many
   * events the business has. The list never holds more events than the search of the log gives at once, so a page
   * number above the last possible page is refused.
   *
   * @get get
   * @var int
   */
  public $i_page = 1;

  /**
   * Key of the business whose passkey activity to list.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>