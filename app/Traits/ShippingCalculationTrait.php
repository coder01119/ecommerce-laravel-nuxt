<?php 

namespace App\Traits;

use App\Models\Order;
use ChrisKonnertz\StringCalc\StringCalc;
use TeamPickr\DistanceMatrix\Frameworks\Laravel\DistanceMatrix;
use TeamPickr\DistanceMatrix\Licenses\StandardLicense;

trait ShippingCalculationTrait{
    public function distance(string $address){
        $license = new StandardLicense(env("GOOGLE_MAPS_KEY"));

        $response = DistanceMatrix::license($license)
        ->addOrigin('A de Graaflaan 5, 2481KL, Woubrugge, NL')
        ->addDestination($address)
        ->request();

        $rows = $response->rows();

        if(empty($rows)){
            return 0;
        }

        $elements = $rows[0]->elements();
        $element = $elements[0];

        return $element->distance() / 1000;
    }
    
    public function costCalculation(string $formula, string $address = ""){
        $stringCalc = new StringCalc();

        $current_formula = $formula;

        if(str_contains($formula, "[distance]")){
            $distance = $this->distance($address);

            $current_formula = str_replace('[distance]', $distance, $current_formula);
        }

        return $stringCalc->calculate($current_formula);
    }
}