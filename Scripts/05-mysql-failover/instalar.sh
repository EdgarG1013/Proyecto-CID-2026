#!/bin/sh
# Instala los scripts de failover en SRV-1 o SRV-2. Ejecutar con sudo desde esta carpeta.
set -e
install -m 700 db-estado db-promover db-replicar-de /usr/local/sbin/
[ -f /root/.db-ha.conf ] || { install -m 600 db-ha.conf.ejemplo /root/.db-ha.conf; echo "Edita /root/.db-ha.conf con la clave de repl"; }
/usr/local/sbin/db-estado
