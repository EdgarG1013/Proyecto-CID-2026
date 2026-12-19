# 12-failover-mysql-y-nagios-rapido

Cambios finales: scripts de promoción de MySQL, alias del firewall y Nagios rápido.

| Archivo | Qué muestra | Fecha |
| --- | --- | --- |
| `01-alias-srv-db.png` | Alias SRV_DB con SRV-1 y SRV-2 | 16/12/2026 17:08 |
| `02-regla-dmz-mysql.png` | Regla DMZ hacia SRV_DB puerto 3306 | 16/12/2026 17:09 |
| `03-srv1-scripts-db.png` | SRV-1: scripts db-estado, db-promover y db-replicar-de | 16/12/2026 17:15 |
| `04-srv2-scripts-db.png` | SRV-2: scripts de failover | 16/12/2026 17:15 |
| `05-srv1-db-estado.png` | SRV-1: principal | 16/12/2026 17:16 |
| `06-srv2-db-estado.png` | SRV-2: réplica al día | 16/12/2026 17:16 |
| `07-srv2-db-promover.png` | SRV-2 promovido a principal | 16/12/2026 17:40 |
| `08-host-override-db.png` | Host Override db.tempest.lab hacia SRV-2 | 16/12/2026 17:41 |
| `09-srv2-insert-prueba.png` | Escritura de prueba en SRV-2 | 16/12/2026 17:41 |
| `10-portal-desde-srv2.png` | Portal mostrando los datos desde SRV-2 | 16/12/2026 17:41 |
| `11-srv1-replicar-de-srv2.png` | SRV-1 se pone al día desde SRV-2 | 16/12/2026 17:43 |
| `12-srv2-solo-lectura-replica.png` | SRV-2 en solo lectura y réplica de SRV-1 | 16/12/2026 17:44 |
| `13-srv1-principal-de-nuevo.png` | SRV-1 vuelve a ser principal | 16/12/2026 17:45 |
| `14-srv2-replica-ok.png` | SRV-2 réplica al día | 16/12/2026 17:45 |
| `15-nagios-plantillas-rapidas.png` | Nagios: plantillas que revisan cada minuto | 16/12/2026 17:58 |
| `16-nagios-verificacion.png` | Nagios: configuración verificada | 16/12/2026 17:59 |
