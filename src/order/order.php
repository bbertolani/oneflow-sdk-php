<?php

declare(strict_types=1);


require_once __DIR__ . "/point/point.php";
require_once __DIR__ . "/orderData/orderData.php";

/**
 * OneFlowOrder class.
 *
 * @extends OneFlowBase
 */
class OneFlowOrder extends OneFlowBase	{

	/**
     * @var mixed
     */
    public $orderData;
    /**
     * @var mixed
     */
    public $destination;
    /**
     * @var mixed
     */
    public $source;
    /**
     * @var array
     */
    public $files;
    /**
     * @var mixed
     */
    public $_id;
    /**
	 * init function.
	 *
	 * @access public
	 * @return void
	 */
	#[\Override]
    public function init()      {

		global $OneFlowFilenames;
		$OneFlowFilenames  = [];

		$this->__addObject("orderData",		"OrderData");
		$this->__addObject("destination",	"Point");
		$this->__addObject("source",		"Point");

		$this->__addArray("files",			"String");

		$this->__addProperty("_id");

    }

	/**
	 * setDestination function.
	 *
	 * @access public
	 * @param mixed $name
	 * @return void
	 */
	public function setDestination($name)	{
		$this->destination->name = $name;
	}

	/**
	 * setOrderData function.
	 *
	 * @access public
	 * @param mixed $orderData
	 * @return void
	 */
	public function setOrderData($orderData)	{
		$this->orderData = $orderData;
	}

	/**
	 * toXML function.
	 *
	 * @access public
	 * @return string
	 */
	public function toXML(){
		$xml  = "<?xml version=\"1.0\" ?".">\n";
		$xml .= "<order>\n";
		$xml .= $this->objectToXML();
		$xml .= "</order>\n";
		return $xml;
	}

	/**
	 * validateOrder function.
	 *
	 * @access public
	 * @return string
	 */
	function validateOrder()	{
		if (count($this->isValid())>0)	{
			$output = "Order NOT Valid\n";
			foreach ($this->getValidationMessages() as $message)	{
				$output .= "$message\n";
			}
		} else	{
			$output = "Valid Order\n";
		};

		return $output;
	}
}

?>
