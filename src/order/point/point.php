<?php

declare(strict_types=1);


/**
 * OneFlowPoint class.
 * 
 * @extends OneFlowBase
 */
class OneFlowPoint extends OneFlowBase	{

	/**
     * @var mixed
     */
    public $id;
    /**
     * @var mixed
     */
    public $name;
    /**
	 * init function.
	 *
	 * @access public
	 * @return void
	 */
	#[\Override]
    public function init()      {  

		$this->__addProperty("id");
		$this->__addProperty("name");
		
    }
	
}

?>
