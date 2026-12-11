<?php

namespace WellnessLiving\Wl\Login\Search\CreditCardSaved;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Clients of a business without a saved credit card, or with one.
 *
 * The clients are the ones that the Power Search criterion "Credit Card Saved" of the client search finds.
 *  No data of a
 * card is read or returned, and nothing is saved.
 *
 * @method WlModelRequest get() Lists the clients of the business without a saved credit card, or with one.  The clients are the same as the Power Search criterion "Credit Card Saved" of the client search finds, with the answer "no", or "yes" when {@link \Wl\Login\Search\CreditCardSaved\ListApi::$is_saved} is `true`. Inactive clients are listed too. The list holds only the clients whose profiles the current staff member may see, and it is as fresh as the index of the client search. The list is paged: a page holds {@link \Wl\Login\Search\CreditCardSaved\ListApi::PAGE_SIZE} clients, and the page with the number {@link \Wl\Login\Search\CreditCardSaved\ListApi::$i_page} is returned. The current user must be a staff member of the business with the privilege to see the client reports.
 */
class ListModel extends WlModelAbstract
{
  /**
   * Clients of the requested page, in the order of their keys.
   *
   * <dl>
   *   <dt>string `text_member`</dt>
   *   <dd>Member ID of the client in the business. An empty string if the client has no member ID.</dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>Full name of the client.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>Key of the client. </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_client = [];

  /**
   * Number of the clients that the search finds, the page not applied.
   *
   * `0` if the search finds no
   * client.
   *
   * @get result
   * @var int
   */
  public $i_count = 0;

  /**
   * Number of the page to return, `1` for the first one.
   *
   * A page beyond the end of the list is empty, while {@link ListModel::$i_count} still tells how many clients the
   * search finds. The search gives at most 262144 clients at once, so a page number above the last possible page
   * is refused.
   *
   * @get get
   * @var int
   */
  public $i_page = 1;

  /**
   * `true` to list the clients with a saved credit card.
   *
   * `false` to list the clients without a saved credit card.
   *
   * @get get
   * @var bool
   */
  public $is_saved = false;

  /**
   * Key of the business whose clients to list.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>