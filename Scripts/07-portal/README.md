# 07 · Portal de clientes

`index.php` va en `/var/www/portal/index.php` de DMZ-1; el rsync lo copia a DMZ-2. Un solo archivo con PHP, CSS y JavaScript, sin librerías externas: facturas, estado del servicio (servidor web y de base de datos), y páginas de proyecto, arquitectura, seguridad y equipo. Lee la conexión de `/etc/portal/db.php`, que no está en el repositorio.

Después de cambiarlo, correr `sudo aide-foto` en DMZ-1 y DMZ-2.
