<?php

declare(strict_types=1);


$colours = [
	"4"=>"4process",
	"1"=>"black",
	"0"=>"none"
];

class cRegistration {
    public $name;
    public $email;
    public $username;
    public $password;
    public $defaultRole;
}

class cWall {
    public $capacity;
    public $name;
}

class cEventType {
    public $code;
    public $name;
    public $description;
    public $phase;
}

class cEvent {
    private $_id;
    private $__v;
    private $averageTime;
    private $setupTime;
    public $code;
    public $eventTypeId;
    public $name;
    public $phase;
    public $description;
    public $wallId;
    public $wallName;
    
    function __construct(public $step, $event){
		$this->name = $event->name;
		$this->code = $event->code;
		$this->description = $event->description;
		$this->phase = $event->phase;
		$this->eventTypeId = $event->_id;
		
		if ($this->phase!="reconcile")	{
			unset($this->wallId);
			unset($this->wallName);
		}

		unset($this->_id);
		unset($this->__v);
		unset($this->averageTime);
		unset($this->setupTime);
		
    }
}

class cFinish     {
    public $side1 = "none";
    public $side2 = "none";
    function __construct()
    {
    }
}

class cColour     {
    public $side1 = "none";
    public $side2 = "none";
    function __construct()
    {
    }
}

class cComponent	{
    private readonly \cColour $colour;
    private readonly \cFinish $finish;
    private array $route = [];
    public $type;
    public $code;
    public $stockId;
    public $width;
    public $height;
    public $paper;
    public $weight;
    public $pages;
    public $ticketTemplate;
    
    function __construct(){
	    $this->colour = new cColour();
	    $this->finish = new cFinish();
    }
}

class cProduct	{

    private array $components = [];
    public $accountId;
    public $imposedInternally = false;
    public $description;
    public $shrinkWrap = false;
    public $binding = "none";
    public $folding = "none";
    public $bulkQuantity = false;
    public $unitWeight = 10;
    public $productCode;
    
    function __construct()
    {
    }
    
}

class cClient	{
    public $active;
    public $name;
    public $wallId;
    public $couriers;
}

class cCourier {
	public $courierId;
	public $courierCode;
	public $courierService;
	public $username;
	public $password;
	public $isDefault;
}

class cSku	{

    public $accountId;
    public $SLADuration;
    public $active;
    public $code;
    public $courierId;
    public $description;
    public $productId;
    public $productionCutOffTime;
    public $productionStartMethod;
    
}

class cPaper	{
	function __construct(public $name, public $code)
    {
    }
}

class cObject	{

}


?>