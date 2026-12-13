# Films – Laravel

Laravel 10 application for the MP0613 module (Desenvolupament web en entorn servidor, DAW2). It reads a list of films from a JSON file, shows it in several listings (old, new, by year, by genre, sorted, count) and lets the user add new films from a form on the home page.

## Getting started

Requirements: PHP 8.1 or newer and Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

The application runs at http://localhost:8000.

## Routes

| Method | URL | Middleware | Controller method | What it shows |
|---|---|---|---|---|
| GET | `/` | – | (closure) | Home page: menu and new film form |
| GET | `/filmout/oldFilms/{year?}` | `year` | `listOldFilms` | Films before `year` (2000 by default) |
| GET | `/filmout/newFilms/{year?}` | `year` | `listNewFilms` | Films from `year` on (2000 by default) |
| GET | `/filmout/films/{year?}/{genre?}` | `year` | `listFilms` | All films, optionally by year and genre |
| GET | `/filmout/filmsByYear/{year?}` | `year` | `listFilmsByYear` | Films of one year |
| GET | `/filmout/filmsByGenre/{genre?}` | `year` | `listFilmsByGenre` | Films of one genre |
| GET | `/filmout/filmsBySortYear/{year?}` | `year` | `sortFilms` | All films, newest first |
| GET | `/filmout/countFilms` | `year` | `countFilms` | Number of films |
| POST | `/filmin/film` | `url` | `createFilm` | Saves a new film and shows all films |

## Sequence diagrams

### Listing films

```mermaid
sequenceDiagram
    actor User
    participant Browser
    participant Router as Router (routes/web.php)
    participant MW as ValidateYear
    participant Ctrl as FilmController
    participant Storage as films.json
    participant View as films/list.blade.php

    User->>Browser: Opens /filmout/oldFilms/1990
    Browser->>Router: GET /filmout/oldFilms/1990
    Router->>MW: handle(request)
    alt year is not numeric
        MW-->>Browser: redirect to /
    else year is numeric or missing
        MW->>Ctrl: listOldFilms(1990)
        Ctrl->>Storage: readFilms()
        Storage-->>Ctrl: array of films
        Ctrl->>Ctrl: keep films with year < 1990
        Ctrl->>View: view('films.list', films, title)
        View-->>Browser: HTML with the table of films
    end
    Browser-->>User: Shows the listing
```

### Adding a film

```mermaid
sequenceDiagram
    actor User
    participant Browser
    participant Router as Router (routes/web.php)
    participant MW as ValidateUrl
    participant Ctrl as FilmController
    participant Storage as films.json
    participant View as Blade views

    User->>Browser: Fills the form and clicks "Enviar"
    Browser->>Router: POST /filmin/film
    Router->>MW: handle(request)
    alt img_url is not a valid URL
        MW-->>Browser: redirect to / with error and old input
    else img_url is valid
        MW->>Ctrl: createFilm(request)
        Ctrl->>Ctrl: validate(name, year, genre, country, duration, img_url)
        Ctrl->>Storage: isFilm(name) reads films
        alt film already exists
            Ctrl-->>Browser: redirect to / with "Esta película ya existe." and old input
        else new film
            Ctrl->>Storage: Storage::put(films + new film)
            Ctrl->>View: listFilms()
            View-->>Browser: HTML with all films, the new one last
        end
    end
    Browser-->>User: Shows the result
```

## Project structure

```
app/Http/Controllers/FilmController.php   listings, count and new film
app/Http/Middleware/ValidateYear.php      year must be numeric
app/Http/Middleware/ValidateUrl.php       img_url must be a valid URL
routes/web.php                            routes
resources/views/layouts/master.blade.php  layout with header and footer
resources/views/welcome.blade.php         home page and form
resources/views/films/list.blade.php      table of films
resources/views/films/count.blade.php     number of films
storage/app/public/films.json             data
```

## Analysis

### 1. Routes

- **1.1. What are they and their purpose?** A route links a URL and an HTTP method to the code that answers it. Here they decide which listing, count or form action runs for each URL.
- **1.2. Where are they defined?** In `routes/web.php`.
- **1.3. How many are there?** Nine: the home page, seven listing routes and one route to add a film.
- **1.4. How do they group?** The seven listing routes are in a group with the `filmout` prefix, which sits inside a group that applies the `year` middleware. The route that adds a film is in a group with the `filmin` prefix. The home page is on its own.
- **1.5. Which prefix do they use?** `filmout` for the routes that read films and `filmin` for the route that adds one.
- **1.6. Which parameters do they use?** Optional `{year?}` and `{genre?}`. `films` takes both, `filmsByGenre` takes `genre`, and the other listings take `year`. `countFilms` and `filmin/film` take none: the new film comes in the form fields.

### 2. Middleware

- **2.1. What are they and their purpose?** Code that runs before the controller and can stop the request. Here they check the input: `ValidateYear` that the year is a number and `ValidateUrl` that the image URL is a valid URL.
- **2.2. Where are they defined?** The classes are in `app/Http/Middleware/`, and their aliases (`year` and `url`) are registered in `app/Http/Kernel.php`.
- **2.3. How many are there?** Two written for this project, `ValidateYear` and `ValidateUrl`, besides the ones Laravel brings by default.
- **2.4. Which parameters do they use?** `ValidateYear` reads the `year` route parameter. `ValidateUrl` reads the `img_url` form field.
- **2.5. When are they invoked?** `ValidateYear` on every request to the `filmout` routes; if the year is not a number it redirects to `/`. `ValidateUrl` on the `POST /filmin/film` request; if the URL is not valid it goes back to `/` with an error and keeps what the user typed.

### 3. Data

- **3.1. Where are they defined?** In `storage/app/public/films.json`. Each film has `name`, `year`, `genre`, `country`, `duration` and `img_url`.
- **3.2. How are they read?** `FilmController::readFilms()` reads the file with `Storage::json('/public/films.json')` and returns an array. `createFilm` writes it back with `Storage::put`.

### 4. Controller

- **4.1. What are they and their purpose?** A controller groups the code that answers the routes: it reads the data, filters or counts it and returns a view.
- **4.2. Where are they defined?** In `app/Http/Controllers/FilmController.php`.
- **4.3. How many are there?** One, `FilmController`, with eight actions, one per route (`listOldFilms`, `listNewFilms`, `listFilms`, `listFilmsByYear`, `listFilmsByGenre`, `sortFilms`, `countFilms` and `createFilm`), and two helpers (`readFilms` and `isFilm`).

### 5. View

- **5.1. What are they and their purpose?** Blade templates that build the HTML the user sees from the data the controller passes.
- **5.2. Where are they defined?** In `resources/views/`.
- **5.3. How many are there?** Four: `layouts/master.blade.php` (layout with the header and footer sections), `welcome.blade.php` (home page and form), `films/list.blade.php` (table of films) and `films/count.blade.php` (number of films).

## Testing

The test cases are in [docs/Pr45-casos-de-prueba.pdf](docs/Pr45-casos-de-prueba.pdf): 15 cases, each with its steps, expected and actual result and a screenshot of every step. A short summary is in [docs/pruebas.md](docs/pruebas.md).

The PHPUnit tests run with:

```bash
php artisan test
```

## Implementation enhancements opened as issues

For more details, check out the [issues here](https://github.com/Stucom-Pelai/M07_UF2_Laravel/issues).
