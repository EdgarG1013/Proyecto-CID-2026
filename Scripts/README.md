# Scripts y configuraciones del Sprint 3

Archivos nuevos de la Fase 3 y de los cambios finales para la sustentación. Cada carpeta indica en qué equipo va cada archivo. Las claves reales **no** están en el repositorio: donde hace falta una, hay un valor `CAMBIAR_...` para reemplazar en el equipo.

| Carpeta | Para qué sirve | Equipos |
| --- | --- | --- |
| `01-registro-central` | rsyslog central con registros de solo anexar | GESTIÓN y todos los servidores |
| `02-nagios` | Hosts, servicios, plantillas rápidas, web con Digest y NRPE | GESTIÓN; SRV-1, SRV-2, DMZ-1, DMZ-2 |
| `03-aide` | Monitoreo de integridad de archivos y atajos | SRV-1, SRV-2, DMZ-1, DMZ-2 |
| `04-vpn-2fa` | FreeRADIUS con TOTP para OpenVPN y DNAT en el Edge | GESTIÓN y Edge |
| `05-mysql-failover` | Promoción de la réplica y vuelta al estado original | SRV-1 y SRV-2 |
| `06-pfblockerng` | Lista negra propia de la empresa | pfSense (interfaz web) |
| `07-portal` | Portal de clientes con facturas y páginas del proyecto | DMZ-1 (el rsync lo copia a DMZ-2) |
