# 05 · Failover de MySQL

Instalar en **SRV-1 y SRV-2**: `sudo ./instalar.sh` y luego poner la clave de `repl` en `/root/.db-ha.conf`.

| Script | Qué hace | Dónde se corre |
| --- | --- | --- |
| `db-estado` | Principal o réplica, estado de la replicación y número de facturas | En cualquiera |
| `db-promover` | Deja de replicar y acepta escrituras | En el que pasa a principal |
| `db-replicar-de <IP>` | Lo vuelve réplica (solo lectura) de esa IP | En el que pasa a réplica |

Promoción: `sudo db-promover` en SRV-2 y Host Override `db.tempest.lab → 10.10.20.11` en pfSense, con `sudo resolvectl flush-caches` en las DMZ. La vuelta está en la *Guía de 3 cambios finales*, sección 1.5.
