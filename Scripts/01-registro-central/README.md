# 01 · Registro central

| Archivo | Destino | Equipo |
| --- | --- | --- |
| `gestion/10-central.conf` | `/etc/rsyslog.d/10-central.conf` | GESTIÓN: recibe por TCP/UDP 514 y guarda una carpeta por equipo |
| `gestion/cron-central-append` | `/etc/cron.d/central-append` | GESTIÓN: cada 5 min marca los registros como solo anexar (`chattr +a`) |
| `clientes/90-central.conf` | `/etc/rsyslog.d/90-central.conf` | SRV-1, SRV-2, DMZ-1, DMZ-2, Réplica: envían todo a GESTIÓN con cola en disco |

Después de copiar: `sudo systemctl restart rsyslog`. En GESTIÓN también `sudo ufw allow from 10.10.0.0/16 to any port 514`.
