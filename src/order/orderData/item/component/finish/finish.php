<?php

declare(strict_types=1);


/**
 * OneFlowFinish class.
 * 
 * @extends OneFlowBase
 */
class OneFlowFinish extends OneFlowBase {

	/**
	 * init function.
	 * 
	 * @access public
	 * @return void
	 */
	#[\Override]
    public function init()      {
	  
		$this->__addProperty("side1","none");
		$this->__addProperty("side2","none");

	}	

}

?>