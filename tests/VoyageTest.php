<?php
use App\Entities\ConseillerVoyage;
use App\Entities\ServiceMeteo;
use PHPUnit\Framework\TestCase;


class VoyageTest extends TestCase {

    public function testPartirSiSoleil(){
        $fauxServiceMeteo = $this->createMock(ServiceMeteo::class);
        $fauxServiceMeteo->method('getTemps')->willReturn('Soleil');
        $Voyage = new ConseillerVoyage($fauxServiceMeteo);
        $reponse = $Voyage->peutOnPartir("Paris");
        $this->assertEquals("Bon Voyage", $reponse);
    }
}