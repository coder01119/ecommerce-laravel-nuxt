# Send Package to SJOEFF

When new order is created, we are sending order as package into SJOEFF.

At this time, we are sending two reuqests to SJOEFF

One is order data and another one is for return label data.

In the Return Label data we are sending static recipient data with Dainek to SJOEFF.

## Request Format for Package

```php
Array
(
    [recipient] => Array
        (
            [email] => m.ras@spaarnegasthuis.nl
            [company_name] =>
            [name] => Marit Tervoort
            [phone_number] => 2134 TM
            [address] => Array
                (
                    [address] => Spaarnepoort
                    [postal_code] => 2134 TM
                    [country] => NL
                    [city] => Hoofddorp
                    [house_number] => 1
                )

        )

    [items] => Array
        (
            [0] => Array
                (
                    [length] => 1
                    [weight] => 1
                    [height] => 1
                    [width] => 1
                    [stackable] =>
                    [sku] =>
                    [quantity] => 1
                    [name] => Silent disco set
                    [value] => 99.173554
                    [type] => package
                )

            [1] => Array
                (
                    [length] => 1
                    [weight] => 1
                    [height] => 1
                    [width] => 1
                    [stackable] =>
                    [sku] =>
                    [quantity] => 1
                    [name] => IPhone tussenstukje
                    [value] => 4.132231
                    [type] => package
                )

        )

    [order_number] => H7828
    [pickup_point] => Array
        (
            [distributor_code] => postnl
            [identifier] => postnl-163326
            [name] => The Read Shop
            [address] => Array
                (
                    [country] => NL
                    [city] => Santpoort-Noord
                    [house_number] => 177
                    [postal_code] => 2071EG
                    [address] => Hoofdstraat
                )

        )

    [service] => Array
        (
            [name] => PostNL Pick up
            [code] => postnl-3533
            [available] => 1
            [price] => 0
            [tax] => 0
            [pickup_point_button] => 1
        )

    [service_code] => postnl-3533
    [packing_method] => none
    [box_id] =>
)

```

## Format for Return label requst

```php
Array
(
    [recipient] = Array
        (
            [email] = pakketten@huurbijdaniek.nl
            [company_name] = Huurbijdaniek.nl
            [name] = Daniek de Groot
            [phone_number] = 085-0600996
            [address] = Array
                (
                    [address] = A de Graaflaan
                    [postal_code] = 2481KL
                    [country] = NL
                    [city] = Woubrugge
                    [house_number] = 5-7870
                )

        )

    [items] = Array
        (
            [0] = Array
                (
                    [length] = 20
                    [weight] = 20
                    [height] = 20
                    [width] = 20
                    [stackable] =
                    [sku] =
                    [quantity] = 1
                    [name] = XL Lasergame set
                    [value] = 69.421488
                    [type] = package
                )

        )

    [order_number] = H7870R
    [packing_method] = none
    [box_id] =
)
```
