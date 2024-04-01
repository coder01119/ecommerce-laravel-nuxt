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

    public function order_weight_rounded(Order $order){
        $order_weight = 0;

        foreach ($order->items as $item) {
            $product = $item->product()->first();

            if(count($product->childrenProducts) == 0){
                $order_weight += $product->weight;
            }else{
                foreach($item->product()->childrenProducts as $child_product){
                    $order_weight += $child_product->weight;
                }
            }
        }

        return ceil($order_weight);
    }
    
    public function costCalculation(string $formula, Order $order, string $address = ""){
        $stringCalc = new StringCalc();

        $current_formula = $formula;

        if(str_contains($formula, "[distance]")){
            $distance = $this->distance($address);

            $current_formula = str_replace('[distance]', $distance, $current_formula);
        }

        if(str_contains($formula, "[order_weight_rounded]")){
            $order_weight = $this->order_weight_rounded($order);

            $current_formula = str_replace('[order_weight_rounded]', $order_weight, $current_formula);
        }

        return $stringCalc->calculate($current_formula);
    }
}