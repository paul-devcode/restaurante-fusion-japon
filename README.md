# Restaurante Fusión Japón

Web de un restaurante ficticio, con carta dinámica y reservas guardadas en base de datos. Es mi proyecto final del ciclo de Desarrollo de Aplicaciones Web (DAW).

![Carta](capturas/carta.png)

## Qué hace

- Muestra la carta por categorías a partir de los platos guardados en MySQL.
- Amplía la foto de cada plato al pulsarla.
- Permite reservar mesa e indicar, si se quiere, un plato de interés.
- Valida la reserva en el servidor: nombre, número de personas, fecha futura y plato existente.
- Se adapta a móvil y escritorio.

![Reservas](capturas/reservas.png)

## Tecnologías

PHP, MySQL/MariaDB, JavaScript, HTML, CSS y Bootstrap 4.

## Cómo ejecutarlo en local

1. Instala [XAMPP](https://www.apachefriends.org/) y arranca Apache y MySQL.
2. Copia esta carpeta en `htdocs` con el nombre `restaurante`.
3. En `http://localhost/phpmyadmin`, crea la base de datos `restaurante_db` e importa `restaurante_db.sql`.
4. Abre `http://localhost/restaurante`.

Por defecto usa el usuario `root` sin contraseña de XAMPP. Para otro servidor, define las variables de entorno `DB_HOST`, `DB_USER`, `DB_PASSWORD` y `DB_NAME`.

## Estructura

| Archivo | Contenido |
|---|---|
| `index.html`, `especialidades.html`, `menuGrupo.html` | Páginas informativas |
| `carta.php` | Carta leída de la base de datos |
| `reservas.php` | Formulario, validación y guardado de reservas |
| `db.php` | Conexión a la base de datos |
| `modal.js` | Ampliación de las fotos de la carta |
| `restaurante_db.sql` | Tablas y platos de ejemplo |

## Seguridad

- Consultas preparadas para los datos que envía el usuario.
- Texto escapado con `htmlspecialchars` antes de mostrarlo.
- Los errores de la base de datos se registran en el servidor y no se enseñan al visitante.

## Pendiente

- Panel de administración para gestionar platos y reservas.
- Control de aforo y de horario de apertura.
- Protección CSRF en el formulario.

## Autor

Pablo Delgado Gil · [LinkedIn](https://www.linkedin.com/in/pablodgil/)
