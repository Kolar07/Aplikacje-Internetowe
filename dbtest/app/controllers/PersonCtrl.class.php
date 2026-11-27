<?php

namespace app\controllers;

use core\App;
use core\Message;
use core\Utils;

/**
 * HelloWorld built in Amelia - sample controller
 *
 * @author Przemysław Kudłacik
 */
class PersonCtrl {
    
    private $im;
    private $naz;

    public function action_personInsert() {
		        
        try {

        $this->im = "Jakub";
        $this->naz = "Jaworek";

            App::getDB()->insert("osoba",[
            "imie" => $this->im,
            "nazwisko" => $this->naz,
            ]);

            
        } catch(\PDOException $e){
            Utils::addErrorMessage("Wystapil nieoczekiwany blad.");
            if(App::getConf()->debug) Utils::addErrorMessage($e->getMessage());
        }

        App::getRouter()->forwardTo("hello");
        
    }
    
}
