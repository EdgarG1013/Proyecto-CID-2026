# 02 · Nagios y NRPE

| Archivo | Destino | Equipo |
| --- | --- | --- |
| `gestion/conf.d/tempest.cfg` | `/etc/nagios4/conf.d/tempest.cfg` | GESTIÓN: hosts, comandos y servicios |
| `gestion/conf.d/tempest-plantillas.cfg` | `/etc/nagios4/conf.d/tempest-plantillas.cfg` | GESTIÓN: revisa cada minuto y alerta a la primera falla |
| `gestion/apache/nagios4-cgi.conf` | `/etc/apache2/conf-available/nagios4-cgi.conf` | GESTIÓN: web de Nagios con autenticación Digest |
| `clientes/nrpe.d/tempest.cfg` | `/etc/nagios/nrpe.d/tempest.cfg` | SRV-1, SRV-2, DMZ-1, DMZ-2 |
| `clientes/plugins/check_mem` | `/usr/local/lib/nagios/check_mem` (755) | SRV-1, SRV-2, DMZ-1, DMZ-2 |
| `clientes/plugins/check_aide` | `/usr/local/lib/nagios/check_aide` (755) | SRV-1, SRV-2, DMZ-1, DMZ-2 |

La clave del usuario MySQL `nagios` va en `/etc/nagios4/resource.cfg` como `$USER3$=...`, solo en GESTIÓN. Verificar antes de reiniciar: `sudo nagios4 -v /etc/nagios4/nagios.cfg`.
