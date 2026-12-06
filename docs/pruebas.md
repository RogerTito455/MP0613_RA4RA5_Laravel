# Pr45 – Casos de prueba

Capturas en `capturas/`, hechas con el servidor local (`php artisan serve`).

| Caso | Qué se prueba | Resultado | Capturas |
|---|---|---|---|
| 1 | Se añade una película válida (`Titanic`, 1997, 195 min) | Se muestra el listado de todas las películas con la nueva al final (y se guarda en `films.json`) | `caso1-1-formulario-relleno.png`, `caso1-2-lista-con-pelicula-nueva.png` |
| 2 | URL de imagen incorrecta (`hola`) | El middleware `ValidateUrl` vuelve a welcome con "La URL de la imagen no es correcta" y conserva lo escrito | `caso2-1-formulario-url-incorrecta.png`, `caso2-2-error-url.png` |
| 3 | Nombre ya existente (`Forrest Gump`) | `isFilm()` devuelve true y se vuelve a welcome con "Esta película ya existe." y conserva lo escrito | `caso3-1-formulario-nombre-existente.png`, `caso3-2-error-ya-existe.png` |
| 4 | Header y footer en todas las páginas | Aparecen en welcome, list y count | `caso4-welcome-header-footer.png`, `caso4-list-header-footer.png`, `caso4-count-header-footer.png` |
