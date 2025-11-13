<?php

class Company {

    public $name;
    public $location;
    public $tot_employees;
    public $costoDipendenteAnnuale;

    public static $total = 0;


    public function __construct($_name , $_location , $_totEmployees , $_costoDipendenteAnnuale){
        $this->name = $_name;
        $this->location = $_location;
        $this->tot_employees = $_totEmployees;
        $this->costoDipendenteAnnuale = $_costoDipendenteAnnuale;

        self::$total += ($this->tot_employees * $this->costoDipendenteAnnuale);
    }

    public function print(){
        if($this->tot_employees > 0){
        echo "L’ufficio $this->name con sede a $this->location ha ben $this->tot_employees dipendenti \n";
        } else {
            echo "L’ufficio $this->name con sede a $this->location non ha dipendenti \n";
        }
    }

    public function calcoloSpesaAnnuale(){
        echo "La spesa annuale e' di " . ($this->tot_employees * $this->costoDipendenteAnnuale) . "\n";
    }

    public static function sommaTotale(){
        echo self::$total . "\n";
    }
}

$azienda1 = new Company("Aulab1", "Bari" , 50 , 500);
$azienda2 = new Company("Aulab2", "Potenza" , 15 , 600);
$azienda3 = new Company("Aulab3", "Roma" , 10 , 700);
$azienda4 = new Company("Aulab4", "Ancona" , 0 , 0);
$azienda5 = new Company("Aulab5", "Milano" , 25 , 900);


$azienda1->print();
$azienda1->calcoloSpesaAnnuale();

$azienda2->print();
$azienda2->calcoloSpesaAnnuale();

$azienda3->print();
$azienda3->calcoloSpesaAnnuale();

$azienda4->print();
$azienda4->calcoloSpesaAnnuale();

$azienda5->print();
$azienda5->calcoloSpesaAnnuale();

Company::sommaTotale();