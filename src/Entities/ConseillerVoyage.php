<?php

namespace App\Entities;

class ConseillerVoyage {
    private $ServiceMeteo;

    public function __construct($ServiceMeteo){
        $this->ServiceMeteo = $ServiceMeteo;
    }

    public function peutOnPartir($ville){
        $temps = $this->ServiceMeteo->getTemps($ville);
        if($temps == "Soleil"){
            return "Bon Voyage";
        }
        return "Restez à la maison";
    }
}
