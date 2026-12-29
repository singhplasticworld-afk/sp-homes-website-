<?php 
class ErrorsController extends AppController
{
    var $name = 'Errors';
    public function beforeFilter() 
    {
        parent::beforeFilter();
        $this->Auth->allow('error404');
    }
	
    public function admin_error_404()
    {
        $this->layout = false;
    }
    public function error404()
    {
        $this->layout = "front_child_layout";
    }
}   
?>