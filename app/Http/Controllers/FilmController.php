<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    /**
     * Read films from storage
     */
    public static function readFilms(): array
    {
        $films = Storage::json('/public/films.json');

        return $films;
    }

    /**
     * List films older than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {
        $old_films = [];
        if (is_null($year)) {
            $year = 2000;
        }

        $title = "Listado de Pelis Antiguas (Antes de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            //foreach ($this->datasource as $film) {
            if ($film['year'] < $year) {
                $old_films[] = $film;
            }
        }

        return view('films.list', ['films' => $old_films, 'title' => $title]);
    }

    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year)) {
            $year = 2000;
        }

        $title = "Listado de Pelis Nuevas (Después de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year) {
                $new_films[] = $film;
            }
        }

        return view('films.list', ['films' => $new_films, 'title' => $title]);
    }

    /**
     * Lista TODAS las películas o filtra x año o categoría.
     */
    public function listFilms($year = null, $genre = null)
    {
        $films_filtered = [];

        $title = 'Listado de todas las pelis';
        $films = FilmController::readFilms();

        if (is_null($year) && is_null($genre)) {
            return view('films.list', ['films' => $films, 'title' => $title]);
        }

        foreach ($films as $film) {
            if ((! is_null($year) && is_null($genre)) && $film['year'] == $year) {
                $title = 'Listado de todas las pelis filtrado x año';
                $films_filtered[] = $film;
            } elseif ((is_null($year) && ! is_null($genre)) && strtolower($film['genre']) == strtolower($genre)) {
                $title = 'Listado de todas las pelis filtrado x categoria';
                $films_filtered[] = $film;
            } elseif (! is_null($year) && ! is_null($genre) && strtolower($film['genre']) == strtolower($genre) && $film['year'] == $year) {
                $title = 'Listado de todas las pelis filtrado x categoria y año';
                $films_filtered[] = $film;
            }
        }

        return view('films.list', ['films' => $films_filtered, 'title' => $title]);
    }

    /**
     * Lista todas las películas o filtra x año.
     */
    public function listFilmsByYear($year = null)
    {
        $films = FilmController::readFilms();

        if (is_null($year)) {
            return view('films.list', ['films' => $films, 'title' => 'Listado de pelis del año']);
        }

        $films_filtered = [];
        foreach ($films as $film) {
            if ($film['year'] == $year) {
                $films_filtered[] = $film;
            }
        }

        return view('films.list', ['films' => $films_filtered, 'title' => "Listado de pelis del año $year"]);
    }

    /**
     * Lista todas las películas o filtra x género.
     */
    public function listFilmsByGenre($genre = null)
    {
        $films_filtered = [];

        $films = FilmController::readFilms();

        if (is_null($genre)) {
            return view('films.list', ['films' => $films, 'title' => 'Listado de pelis de género']);
        }

        foreach ($films as $film) {
            if (strtolower($film['genre']) == strtolower($genre)) {
                $films_filtered[] = $film;
            }
        }

        return view('films.list', ['films' => $films_filtered, 'title' => "Listado de pelis del genero $genre"]);
    }

    /**
     * Lista todas las películas ordenadas por año (ascendente)
     */
    public function sortFilms()
    {
        $films = FilmController::readFilms();

        usort($films, function ($a, $b) {
            return $b['year'] - $a['year'];
        });

        return view('films.list', ['films' => $films, 'title' => 'Listado de pelis por año (ascendente)']);
    }
    /**
     * Lista todas las películas ordenadas por año (ascendente)
     */
    public function countFilms()
    {
        $count = 0;

        $films = FilmController::readFilms();


        foreach ($films as $film) {
            $count++;
        }

        return view('films.count', ['counter' => $count, 'title' => "Cantidad de películas " . $count]);
    }

    /**
     * Crea la película validando lo siguiente:
     * As a user I want to register new film in our films repository from main page.
     * The data required will be:
     * name, as free text
     * year, as number
     * genre, as free text
     * country, as free text
     * duraƟon, as number
     * url image, as free text
     *It is not allowed to add a film which url image is not correct.
     * It is not allowed to add a film if it already exists.
     */
    public function createFilm(Request $request)
    {
        // 1. Validar los datos del formulario
        $request->validate([
            'name' => 'required|string',
            'year' => 'required|integer',
            'genre' => 'required|string',
            'country' => 'required|string',
            'duration' => 'required|integer|min:1',
            'img_url' => 'required|string',
        ]);

        // 2. Comprobar si la película ya existe
        if ($this->isFilm($request->name)) {
            return redirect('/')
                ->with('error', 'Esta película ya existe.');
        }

        // 3. Leer las películas existentes
        $films = FilmController::readFilms();

        // 4. Crear la nueva película
        $newFilm = [
            'name' => $request->name,
            'year' => (int) $request->year,
            'genre' => $request->genre,
            'country' => $request->country,
            'duration' => (int) $request->duration,
            'img_url' => $request->img_url
        ];

        // 5. Añadir la película al array
        $films[] = $newFilm;

        // 6. Guardar las películas en el archivo JSON
        Storage::put(
            'public/films.json',
            json_encode($films, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
        
        // 7. Mostrar todas las películas, incluida la nueva
        return $this->listFilms();
    }

    /**
     * Devuelve true si ya existe una película con ese nombre
     */
    public function isFilm($name): bool
    {
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if (strtolower($film['name']) == strtolower($name)) {
                return true;
            }
        }

        return false;
    }
}
