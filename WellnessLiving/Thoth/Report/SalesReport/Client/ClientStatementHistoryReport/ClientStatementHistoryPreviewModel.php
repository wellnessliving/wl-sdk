<?php

namespace WellnessLiving\Thoth\Report\SalesReport\Client\ClientStatementHistoryReport;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Returns the HTML of a previously generated account statement for a preview in the application.
 *
 * The HTML shows the same statement as the PDF that {@link ClientStatementHistoryDownloadModel} gives.
 *
 * @method WlModelRequest get() Returns the HTML of an account statement.  Checks that the statement belongs to the business and that the caller has access to the profile of the client, then gives the statement as a complete HTML document for a preview in an isolated frame.
 */
class ClientStatementHistoryPreviewModel extends WlModelAbstract
{
  /**
   * The complete HTML document of the statement, to be shown in an isolated frame.
   *
   * The styles are inline, the logo is embedded as a data URI, and there are no scripts, so the document loads
   * nothing from outside. The status badges of the transactions have no icon: they keep their colour and text.
   *
   * @get result
   * @var string
   */
  public $html_statement = '';

  /**
   * Business key. 
   *
   * Required: `null` means that it was not passed, and the request is refused.
   *
   * @get get
   * @var string|null
   */
  public $k_business = null;

  /**
   * Statement key.
   *
   * Required: `null` means that it was not passed, and the request is refused.
   *
   * @get get
   * @var string|null
   */
  public $k_statement = null;
}

?>