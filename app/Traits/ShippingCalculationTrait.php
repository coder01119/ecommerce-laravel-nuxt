<?php

namespace App\Traits;

use App\Models\Order;
use App\Models\Product;
use ChrisKonnertz\StringCalc\StringCalc;
use Illuminate\Support\Collection;
use TeamPickr\DistanceMatrix\Frameworks\Laravel\DistanceMatrix;
use TeamPickr\DistanceMatrix\Licenses\StandardLicense;

trait ShippingCalculationTrait
{
    public function distance(string $address)
    {
        $license = new StandardLicense(env("GOOGLE_MAPS_KEY"));

        $response = DistanceMatrix::license($license)
            ->addOrigin('A de Graaflaan 5, 2481KL, Woubrugge, NL')
            ->addDestination($address)
            ->request();

        $rows = $response->rows();

        if (empty($rows)) {
            return 1;
        }

        $elements = $rows[0]->elements();
        $element = $elements[0];

        return $element->distance() / 1000;
    }

    public function orderWeightRounded(Collection $order_items)
    {
        if($order_items->isEmpty())
            return 1;

        $order_weight = 0;

        foreach ($order_items as $item) {
            $product = Product::find($item['product_id']);

            if (count($product->childrenProducts) == 0) {
                $order_weight += $product->weight * $item['quantity'];
            }
        }

        return ceil($order_weight) < 1 ? 1 : ceil($order_weight);
    }

    public function costCalculation(string $formula, $order_items = null, string $address = "", float $order_total = 0.0)
    {
        $stringCalc = new StringCalc();

        $current_formula = $formula;

        if (str_contains($formula, "[distance]")) {
            $distance = $this->distance($address);

            $current_formula = str_replace('[distance]', $distance, $current_formula);
        }

        if (str_contains($formula, "[order_weight_rounded]")) {
            $order_weight = $this->orderWeightRounded($order_items);

            $current_formula = str_replace('[order_weight_rounded]', $order_weight, $current_formula);
        }

        if (str_contains($formula, "[order_total_rounded]")) {
            $order_total = ceil($order_total / 100) * 100;

            $current_formula = str_replace('[order_total_rounded]', $order_total, $current_formula);
        }

        return $stringCalc->calculate($current_formula);
    }
}