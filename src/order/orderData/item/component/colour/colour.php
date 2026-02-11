<?php

declare(strict_types=1);


/**
 * OneFlowColour class.
 * 
 * @extends OneFlowBase
 */
class OneFlowColour extends OneFlowBase {

	/**
	 * init function.
	 * 
	 * @access public
	 * @return void
	 */
	#[\Override]
    public function init()      {
	  
		$this->__addProperty("side1","4process");
		$this->__addProperty("side2","4process");
	}	
}

?>