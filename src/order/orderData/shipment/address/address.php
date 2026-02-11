<?php

declare(strict_types=1);


/**
 * OneFlowAddress class.
 *
 * @extends OneFlowBase
 */
class OneFlowAddress extends OneFlowBase {

	/**
     * @var mixed
     */
    public $name;
    /**
     * @var mixed
     */
    public $companyName;
    /**
     * @var mixed
     */
    public $address1;
    /**
     * @var mixed
     */
    public $address2;
    /**
     * @var mixed
     */
    public $address3;
    /**
     * @var mixed
     */
    public $town;
    /**
     * @var mixed
     */
    public $state;
    /**
     * @var mixed
     */
    public $postcode;
    /**
     * @var mixed
     */
    public $isoCountry;
    /**
     * @var mixed
     */
    public $country;
    /**
     * @var mixed
     */
    public $phone;
    /**
     * @var mixed
     */
    public $email;
    /**
	 * init function.
	 *
	 * @access public
	 * @return void
	 */
	#[\Override]
    public function init()      {

		$this->__addProperty("name", "", true);
		$this->__addProperty("companyName");
		$this->__addProperty("address1", "", true);
		$this->__addProperty("address2", "");
		$this->__addProperty("address3", "");
		$this->__addProperty("town", "", true);
		$this->__addProperty("state", "");
		$this->__addProperty("postcode", "");
		$this->__addProperty("isoCountry", "", true);
		$this->__addProperty("country", "");
		$this->__addProperty("phone");
		$this->__addProperty("email", "");
	}
}

?>
