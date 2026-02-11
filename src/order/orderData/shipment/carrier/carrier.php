<?php

declare(strict_types=1);


/**
 * OneFlowCarrier class.
 * 
 * @extends OneFlowBase
 */
class OneFlowCarrier extends OneFlowBase {

	/**
     * @var mixed
     */
    public $code;
    /**
     * @var mixed
     */
    public $service;
    /**
     * @var mixed
     */
    public $alias;
    /**
	 * init function.
	 * 
	 * @access public
	 * @return void
	 */
	#[\Override]
    public function init()      {
	  
		$this->__addProperty("code");
		$this->__addProperty("service");
		$this->__addProperty("alias");
	}	
}

?>
