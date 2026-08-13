## Bus Tracker Uni - Backend

The goal of this project is to create a short app that allows students to see where the university bus is on its route.
_This covers only a small portion of the backend and does not include authentication._
<br/>
<br/>
<br/>
**Other apps that are part of the project**
- [Student App](https://github.com/abrahamuchos/bus_tracker_student_app) - An app that allows students to see the bus's current location.
- [Bus App ](https://github.com/abrahamuchos/bus_tracker_app) - Bus app that tracks the bus and determines the route it takes.

## ✅ Features

- Post Bus location (trip). Store into database.
- Websocket to tracking bus.
- No Auth.

## ⚙️ Tech Stack

- Laravel 12
- Laravel Reverb
- Postgres 14

## 💾 Installation

Install and run

1. Clone and move to folder

```bash
$ git clone git@github.com:abrahamuchos/bus-tracker-uni.git
$ cd bus-tracker-uni
```

2. Install dependencies

```bash
$  composer install
```

3. Create a copy of the `.env.example` file and rename it to `.env`. Next, configure the necessary environment
   variables.

5. Generate an application key by running `php artisan key:generate`.

5. Run `php artisan migrate` to create the database tables.

6. Run `php artisan db:seed` to create dummy data and admin user.

7. Run `php artisan serve --host=0.0.0.0 --port=8000` to start the Laravel development server.

8. Run `php reverb:start --debug` to start Reverb server (in debug mode).

## 📦 Environment Variables

To run this project, you will need to add the following environment variables to your .env file

```
DB_HOST=
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

REVERB_APP_ID=
REVERB_APP_KEY=
REVERB_APP_SECRET=
```

## 🗂️ Docs

### Fake data (seeds)

The `docs/maps` folder contains a route intended for testing and use as dummy data; it is already in Google Polyline
format.
To use a different one, check the seed in `database/seeders/RouteSeeder.php`; within the private `_getRoutes` method,
you can pass a different file as a Polyline to generate a new route.

If you do not have a Polyline, you can use coordinates and call `PolylineEncoder::encode($points)`, where `$points` is
an array of latitude and longitude values.

### Recursos para crear rutas

If you want to create new routes, they must be Google Polylines; we have two web resources available to help with this.

- https://brouter.de/brouter-web/ - Here we can define lines (routes) and export them in GeoJSON or CSV format.
- https://geojson.io/ - Here, we convert the GeoJSON to a Google Polyline or KML. You need to import the GeoJSON and
  then export it here as a Polyline.

1. Define the route in BRouter Web (select "Car").
2. Export the route as GeoJSON from BRouter Web.
3. Import the created GeoJSON file into GeoJSON.io.
4. Export it as a Google Polyline from GeoJSON.io.
5. Done—you now have the Google Polyline.

For [Lockito](https://play.google.com/store/apps/details?id=fr.dvilleneuve.lockito), you need to use KML (you can import
it from within Lockito).

## 🧑‍💻 Authors

- [Portfolio - Abrahamuchos](https://abrahamuchos.onrender.com/)
- [@abrahamuchos](https://github.com/abrahamuchos)
- [Contact mail](mailto:abrahmuchos@gmail.com)

## 📄 License

[MIT](https://choosealicense.com/licenses/mit/)

