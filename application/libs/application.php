<?php
class Application
{
    
	private $controller;
    private $action;
    public function __construct()
    {
		$this->GetParmeters();
		if($this->controller)
		{
            if(file_exists(CONTROLLER_PATH . $this->controller . '.php')) 
			{
                require_once CONTROLLER_PATH . $this->controller . '.php';
				
                $this->controller = new $this->controller();
				
                if($this->action)
				{
                    if(method_exists($this->controller, $this->action))
					{
						if(!empty($this->params))
						{
							$this->controller->{$this->action}($this->params);
						}else{
							$this->controller->{$this->action}();
						}
					}else {
						die('Access denied.');
					}
				} else {
           			if(method_exists($this->controller, 'home')) {
						$this->controller->index();
					}else{
						die('Access denied.');
					}
                }
         
            } else {
				die('Access denied.');
            }
      
        } else {
            require_once CONTROLLER_PATH . 'home.php';
            $controller = new Home();
            $controller->index();
        }
    }

    private function GetParmeters()
    {
        if (isset($_GET['url'])) 
		{
			
			$url = rtrim($_GET['url'], '/');
			$url = safe($url);
         	$controllerAction = explode('/', $url);
			if(isset($controllerAction[0]) and $controllerAction[0]=='v')
			{
				$controllerAction[3]= $controllerAction[1];
				$controllerAction[0]= 'home';
				$controllerAction[1]='view';
				$controllerAction[2]='card';
			}elseif(isset($controllerAction[0]) and $controllerAction[0]=='qr'){
				$controllerAction[3]= $controllerAction[1];
				$controllerAction[0]= 'client';
				$controllerAction[1]='checking';
				$controllerAction[2]='qr';
			}
			
			$this->controller = (isset($controllerAction[0]) ? $controllerAction[0] : null);
            $this->action = (isset($controllerAction[1]) ? $controllerAction[1] : null);
			unset($controllerAction[0]);
			unset($controllerAction[1]);
			$this->params = (!empty($controllerAction)? $controllerAction : null);
		}
    }
}
