# Huurbijdanike.nl Admin

The project is an admin panel for Huurbijdanike.nl.

## 1. Description

This project was developed using Laravel 10 and Vue 3 with Vite.

## 2. Features

### 2.1 Order Statuses

To initialize statuses table, run the Seeds

1 trash : Afval
2 pending-payment : In afwachting van betaling
3 processing : Verwerken
4 retour-ontvangen : Retour ontvangen
5 gecontroleerd : Gecontroleerd
6 unfinished-order : Unfinished order
7 packed-order : Ingepakte bestelling
9 onderweg : Onderweg
10 cancelled : Geannuleerd
11 refunded : Refunded
12 failed : Failed
13 pending-quote : Pending Quote
14 expired-quote : Expired Quote
15 accepted-quote : Accepted Quote
16 rejected-quote : Rejected Quote
17 onderweg-terug : Onderweg terug
18 pickup-ready : Klaar voor afhalen

### 2.2 QR Code Links

Here QR-codes which we use:

1. Laserguns: https://chart.googleapis.com/chart?cht=qr&chl=http%3A%2F%2Fsurl.li%2Ffhheb&chs=180x180&choe=UTF-8&chld=L%7C2
2. Silentdisco: https://chart.googleapis.com/chart?cht=qr&chl=http%3A%2F%2Fsurl.li%2Ffhgkb&chs=180x180&choe=UTF-8&chld=L%7C2
3. Archey tag: https://chart.googleapis.com/chart?cht=qr&chl=http%3A%2F%2Fsurl.li%2Ffhhft&chs=180x180&choe=UTF-8&chld=L%7C2
4. Pop huren: https://chart.googleapis.com/chart?cht=qr&chl=https%3A%2F%2Fg.page%2Fr%2FCcYgmRgbzcPnEAI%2Freview&chs=180x180&choe=UTF-8&chld=L%7C2

This QR code is used for Packing Slip function.

### 2.3 Add rule

To start the shipment methode add also rules:

Pick point POST NL:
1 Verzendlabel(s)
1 Tyraps voldoende voor elke kist

Afhalen bij Huurbijdaniek:
1 Tyraps voldoende voor elke kist

Laten Bezorgen door Huurbijdaniek:
1 Tyraps voldoende voor elke kist

### Packing Slip

If the reservation spans over different days between the start and end, or if the shipping method is "Afhalen in Woubrugge", a note will be displayed on the packing slip.

## 3. Installation

1. Clone the repository: `git clone https://github.com/your-username/project-name.git`
2. Navigate to the project directory: `cd project-name`
3. Install the dependencies: `composer install && npm install`
4. Configure the environment variables:
    - Rename `.env.example` to `.env` and update the necessary values.
    - Generate an application key: `php artisan key:generate`
5. Run the migrations: `php artisan migrate`
6. Build the front-end assets: `npm run dev` (for development) or `npm run prod` (for production)
7. Start the development server: `php artisan serve`

## 4. Usage

1. Access the admin panel by visiting: `http://127.0.0.1:8000/`
2. Provide your credentials to log in.
3. Explore and use the various features of the admin panel.

## 5. Contributing

Contributions are welcome! If you find any issues or have suggestions for improvements, please open an issue or submit a pull request.

## 6. License

This project is licensed under the [MIT License](https://opensource.org/licenses/MIT).
