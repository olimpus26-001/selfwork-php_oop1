<?php

class Company{
    public $name;
    public $location;
    public $tot_employees;
    
    public function __construct($nomeAzienda, $sitoAzienda, $totAssunti) {
        $this-> name = $nomeAzienda;
        $this -> location = $sitoAzienda;
        $this -> tot_employees = $totAssunti;
    }

    public function numeroAssunti() {
        if ($this->tot_employees > 0) {
            echo "l'ufficio $this->name con sede in $this->location ha $this->tot_employees dipendenti \n";
        }else{
            echo "l'ufficio $this->name con sede in $this->location non ha dipendenti \n";
        }
    }
}

$azienda1 = new Company("Lamborghini", "Italia", 10000);
print_r($azienda1);
$azienda1->numeroAssunti();

$azienda2 = new Company("Ford", "USA", 40000);
print_r($azienda2);
$azienda2->numeroAssunti();

$azienda3 = new Company("BMW", "Germania", 9500);
print_r($azienda3);
$azienda3->numeroAssunti();

$azienda4 = new Company("Nissan", "Giappone", 37540);
print_r($azienda4);
$azienda4->numeroAssunti();

$azienda5 = new Company("Tesla", "Canda", 0);
print_r($azienda5);
$azienda5->numeroAssunti();

//dovete scusarmi se consegno il selfwork incompleto ma non ho capito la traccia riguardo le spese, o non vedo a quanto ammonterebbe la spesa annuale di ogni azienda.