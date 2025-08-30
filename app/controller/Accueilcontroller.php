<?php


class Accueilcontroller
{


    private $utilisateurmodel;
     private $analysesmodel;
    public $viewData = [];

    // public function __construct()
    // {   $this->utilisateurmodel = new Utilisateurmodel();
    //     $this->analysesmodel = new Analysesmodel();
        
    // }


    protected function view($viewName, $data = [])
    {
        $this->viewData = $data;
        return $viewName;
    }
   

    public function accueil(){
        return 'accueil';
    }
}
?>



