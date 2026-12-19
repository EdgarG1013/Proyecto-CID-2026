# 03 · AIDE

| Archivo | Destino |
| --- | --- |
| `aide-tempest.conf` | `/etc/aide/aide-tempest.conf` (en SRV-1 y SRV-2 se quita la línea `/var/www/portal`) |
| `cron-aide-tempest` | `/etc/cron.d/aide-tempest`: revisión cada 15 minutos |
| `aide-revisar` | `/usr/local/sbin/aide-revisar` (700): revisa ya, sin esperar el cron |
| `aide-foto` | `/usr/local/sbin/aide-foto` (700): nueva foto después de un cambio autorizado |

Primera vez: `sudo install -d -m 750 -g nagios /var/log/aide` y `sudo aide-foto`. El plugin de Nagios `check_aide` está en `02-nagios/clientes/plugins/`.
