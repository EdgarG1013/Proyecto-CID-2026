# Evidencias Sprint 2 · Fase 2: servidores (VLAN 20) y DMZ (VLAN 30)

Capturas tomadas del 01/12/2026 al 03/12/2026 en VirtualBox (dominio `tempest.lab`). Llegaron 468 capturas: se conservan 456 y se quitaron 12 porque estaban repetidas o mostraban un error que se corrige en la captura siguiente. **Las capturas con contraseñas en texto plano se dejaron a propósito**: es un laboratorio y sirven para recuperar accesos.

Estado: la fase 2 (SRV-1, SRV-2, TrueNAS, réplica ZFS, DMZ-1, DMZ-2 y publicación en pfSense) está montada. Falta la fase 3: servidor de GESTIÓN y cliente Debian.

## Contenido

1. [Cómo está organizado](#cómo-está-organizado)
2. [Accesos y usuarios](#accesos-y-usuarios)
3. [Pendientes y hallazgos](#pendientes-y-hallazgos)
4. [Qué falta para la fase 3](#qué-falta-para-la-fase-3)
5. [Capturas eliminadas](#capturas-eliminadas)
6. [Lista de capturas por carpeta](#lista-de-capturas-por-carpeta)

## Cómo está organizado

- Una carpeta por máquina (`00` a `08`) y dentro una subcarpeta por paso (A, B, C...).
- Los archivos se numeran seguidos dentro de cada máquina (`001`, `002`...) en el orden de los pasos.
- `08_DMZ-servicios` junta lo que se hizo a la vez en DMZ-1 y DMZ-2; casi todos los archivos empiezan por `dmz1-` o `dmz2-` según el nodo.
- `indice_evidencias.csv` tiene cada captura con su número cronológico (1 a 468), su carpeta, su descripción y su nombre original (`Captura de pantalla AAAA-MM-DD HHMMSS.png`).
- En este documento las capturas se citan como `carpeta/fase/número`, por ejemplo `01_SRV-1/G_MySQL-usuarios/059`.

Cambios de orden respecto a la hora de captura:

- La configuración del bastión (ruta a 10.10.0.0/16) quedó en `00_Host/B` aunque se tomó en medio de la instalación de SRV-1.
- La zona horaria de TrueNAS (`04_TrueNAS/G`) se cambió en medio de la replicación; se dejó aparte.
- La publicación de los registros DKIM, SPF y DMARC en la zona quedó en `01_SRV-1/J`, que es donde se editó.
- No hay capturas de la creación de la VM DMZ-2 en VirtualBox: `07_DMZ-2` empieza en el instalador.

## Accesos y usuarios

Las contraseñas que no aparecen en ninguna captura (campos con `*****`) quedan como **«no visible»**: conviene anotarlas aquí para no perderlas.

### Cómo se entra a cada equipo

| Equipo | Dirección | Cómo se entra | Usuario | Contraseña | Captura |
| --- | --- | --- | --- | --- | --- |
| Bastión admin-vlan40 | 127.0.0.1:2222 (reenvío de VirtualBox) | `ssh bastion` | johnny | no visible | `00_Host/A_ssh-config/002`, `00_Host/B_bastion-ruta/006` |
| pfSense-1 (web) | https://127.0.0.1:8443 → 10.10.40.2 | Túnel del `ssh bastion` | Tempest | no visible | `03_pfSense/D_alias/019` |
| pfSense-2 (web) | https://127.0.0.1:9443 → 10.10.40.3 | Túnel del `ssh bastion` | (del Sprint 1) | no visible | `00_Host/A_ssh-config/002` |
| SRV-1 | 10.10.20.10 | `ssh srv1` (ProxyJump bastion) | sysadmin | no visible | `01_SRV-1/B_instalar-Ubuntu/006`, `01_SRV-1/C_red-y-endurecimiento/009` |
| SRV-2 | 10.10.20.11 | `ssh srv2` | sysadmin | no visible | `02_SRV-2/B_instalar-Ubuntu/006`, `02_SRV-2/C_red-y-endurecimiento/009` |
| TrueNAS (web) | https://truenas.tempest.lab:8444 → 10.10.20.30:443 | Túnel + línea en `hosts` de Windows | truenas_admin | no visible | `04_TrueNAS/B_instalar/011`, `04_TrueNAS/B_instalar/012`, `00_Host/C_confianza-CA/015`, `00_Host/C_confianza-CA/016` |
| Réplica ZFS | 10.10.20.31 | `ssh replica` | sysadmin (sudo) | no visible | `05_Replica-ZFS/B_instalar-Debian/016`, `05_Replica-ZFS/B_instalar-Debian/018`, `05_Replica-ZFS/C_acceso-y-sudo/034`, `05_Replica-ZFS/C_acceso-y-sudo/036` |
| Réplica ZFS (root) | 10.10.20.31 | Consola; por SSH solo con la llave de TrueNAS | root | no visible | `05_Replica-ZFS/B_instalar-Debian/014`, `05_Replica-ZFS/F_endurecimiento/046` |
| DMZ-1 | 10.10.30.11 | `ssh dmz1` | sysadmin | no visible | `06_DMZ-1/B_instalar-Ubuntu/009`, `06_DMZ-1/C_red-y-endurecimiento/011` |
| DMZ-2 | 10.10.30.12 | `ssh dmz2` | sysadmin | no visible | `07_DMZ-2/A_instalar-Ubuntu/007`, `07_DMZ-2/B_red-y-endurecimiento/009` |
| GESTIÓN | 10.10.40.10 | `ssh gestion` (ya está en el config) | sysadmin | — (fase 3) | `00_Host/A_ssh-config/002` |

Las líneas `Host` del archivo `~/.ssh/config` de Windows (bastión, srv1, srv2, replica, dmz1, dmz2, gestion y los túneles 8443, 9443 y 8444) están en `00_Host/A_ssh-config/002`.

### Usuarios de MySQL (creados en SRV-1 y replicados a SRV-2)

| Usuario | Desde | Contraseña | Permisos | Captura |
| --- | --- | --- | --- | --- |
| repl | 10.10.20.10 y 10.10.20.11 (REQUIRE SSL) | `Tempest*123` | REPLICATION SLAVE | `01_SRV-1/G_MySQL-usuarios/059` |
| app | 10.10.30.11 y 10.10.30.12 (REQUIRE SSL) | `Tempest*123` | SELECT, INSERT, UPDATE en `facturacion` | `01_SRV-1/G_MySQL-usuarios/059`, `08_DMZ-servicios/D_portal-PHP/027` |
| respaldo | localhost | `Tempest*123` | Solo lectura y bloqueo para volcados | `01_SRV-1/G_MySQL-usuarios/060` |
| nagios | 10.10.40.10 (REQUIRE SSL) | `Tempest*123` | USAGE, REPLICATION CLIENT | `01_SRV-1/G_MySQL-usuarios/060` |
| dba | 10.10.40.% (REQUIRE SSL) | `Tempest*123` | ALL con GRANT OPTION | `01_SRV-1/G_MySQL-usuarios/060` |
| root | localhost | la de `mysql_secure_installation` (no visible) | Sin acceso remoto | `01_SRV-1/F_MySQL-primario/051`, `02_SRV-2/F_MySQL-replica/042` |

El portal lee la conexión de `/etc/portal/db.php` en DMZ-1 y DMZ-2 (host `db.tempest.lab`, usuario `app`, clave `Tempest*123`, base `facturacion`): `08_DMZ-servicios/D_portal-PHP/027`, `08_DMZ-servicios/D_portal-PHP/028`.

### Usuarios de servicios

| Servicio | Usuarios | Contraseña | Captura |
| --- | --- | --- | --- |
| SMB de TrueNAS (recurso `compartido`) | edgar, johnny, farid | no visible | `04_TrueNAS/D_pool-y-SMB/038`, `04_TrueNAS/D_pool-y-SMB/039`, `04_TrueNAS/D_pool-y-SMB/040` |
| Correo (buzones Maildir en DMZ-1) | farid, edgar, johnny, soporte | no visible (se escribió con `adduser`) | `08_DMZ-servicios/H_correo/067` |
| Sincronización del portal | websync en DMZ-2 (sin contraseña, solo llave) | — | `08_DMZ-servicios/E_sincronizacion/037` |

### Llaves y secretos guardados

| Qué | Dónde | Captura |
| --- | --- | --- |
| Llave de cifrado del pool `tanque` | `Descargas\dataset_tanque_keys.json` en el PC de Edgar (hay dos copias) | `04_TrueNAS/D_pool-y-SMB/032`, `00_Host/C_confianza-CA/009` |
| CA Tempest Root CA y certificados (portal, mail, truenas, gestion, db) con sus llaves | `Descargas` del PC de Edgar | `00_Host/C_confianza-CA/008`, `00_Host/C_confianza-CA/009` |
| Llave TSIG `xfer-key` de las transferencias DNS | `/etc/bind` de SRV-1 y SRV-2 (root:bind 640) | `01_SRV-1/D_DNS-primario/028`, `02_SRV-2/D_DNS-secundario/026` |
| Llave SSH `replica-key` de TrueNAS | TrueNAS > Backup Credentials; entra como root a la réplica solo desde 10.10.20.30 | `04_TrueNAS/F_replicacion-ZFS/058`, `05_Replica-ZFS/G_llave-TrueNAS/049`, `04_TrueNAS/F_replicacion-ZFS/060` |
| Llave SSH de sincronización | `/root/.ssh/sync_dmz2` en DMZ-1; entra como websync a DMZ-2 solo desde 10.10.30.11 | `08_DMZ-servicios/E_sincronizacion/038`, `08_DMZ-servicios/E_sincronizacion/040` |
| Llave DKIM `s2026` | `/etc/opendkim/keys/tempest.lab/s2026.private` en DMZ-1 y DMZ-2 | `08_DMZ-servicios/H_correo/072`, `08_DMZ-servicios/I_correo-MX2/086` |
| Llaves de MySQL (keyring) | `/var/lib/mysql-keyring` de SRV-1 y SRV-2 | `01_SRV-1/F_MySQL-primario/053`, `02_SRV-2/F_MySQL-replica/044` |

### Direcciones de la fase 2

| Nombre | IP | Rol |
| --- | --- | --- |
| srv1 / db | 10.10.20.10 | DNS primario, MySQL primario (db.tempest.lab, TTL 60) |
| srv2 | 10.10.20.11 | DNS secundario, MySQL réplica |
| truenas | 10.10.20.30 | NAS, SMB |
| replica | 10.10.20.31 | Réplica ZFS |
| dmz1 / mail1 | 10.10.30.11 | Apache :8080, HAProxy, Keepalived MASTER, MX 10 |
| dmz2 / mail2 | 10.10.30.12 | Apache :8080, HAProxy, Keepalived BACKUP, MX 20 |
| portal | 10.10.30.100 | VIP de Keepalived, HTTPS |
| WAN portal y MX1 | 192.168.100.4 | NAT a 10.10.30.100:443 y 10.10.30.11:25 |
| WAN MX2 | 192.168.100.5 | NAT a 10.10.30.12:25 |
| gestion | 10.10.40.10 | Fase 3 |
| bastion | 10.10.40.50 | admin-vlan40 |

Zona completa con registros A, MX, SPF, DMARC y DKIM: `01_SRV-1/J_DNS-correo/068`.

## Pendientes y hallazgos

Ordenados de más a menos importante. Cada punto dice qué captura lo muestra y cómo arreglarlo.

### 1. Postfix de DMZ-1 quedó sin TLS, SASL ni milters

- **Qué pasa:** El `postconf -e` largo falló con `-bash: !SSLv2,: event not found` (`08_DMZ-servicios/H_correo/068`): bash interpreta el `!` dentro de comillas dobles y **no se aplicó ninguna** de esas opciones (TLS, `smtpd_sasl_type dovecot`, restricciones, SPF y milters). El correo de prueba llegó porque Postfix usa valores por defecto, pero el buzón muestra `dmarc=none` y ningún `dkim=pass` (`08_DMZ-servicios/K_prueba-correo/100`): DMZ-1 no está verificando.
- **Cómo arreglarlo:** Repetir el comando con comillas simples (o ejecutar antes `set +H`), luego `sudo postconf -n | grep -E 'tls|sasl|milter'`, `sudo systemctl restart postfix`, y volver a enviar el correo de prueba hasta ver `dkim=pass` y `dmarc=pass`. Probar también 587 y 465 con `openssl s_client -starttls smtp -connect mail1.tempest.lab:587` y `-connect mail1.tempest.lab:465`.

### 2. HAProxy: error en la línea 51 de haproxy.cfg

- **Qué pasa:** `haproxy -c` falla en DMZ-1 y DMZ-2 por `%[srv_name]`, que no existe en HAProxy 2.0 de Ubuntu 20.04 (`08_DMZ-servicios/F_haproxy-keepalived/049`, `08_DMZ-servicios/F_haproxy-keepalived/050`). La prueba de failover funciona después (`08_DMZ-servicios/G_prueba-failover/057`, `08_DMZ-servicios/G_prueba-failover/060`, `08_DMZ-servicios/G_prueba-failover/061`), así que el archivo se arregló, pero **no hay captura del arreglo**.
- **Cómo arreglarlo:** Cambiar la línea por `http-response set-header X-Nodo %s` (o quitarla), y para el aviso de DH agregar `tune.ssl.default-dh-param 2048` en `global`. Tomar captura de `sudo haproxy -c -f /etc/haproxy/haproxy.cfg` con «Configuration file is valid» en los dos nodos.

### 3. Replicación MySQL: la clave se escribió como `<clave-repl>`

- **Qué pasa:** `CHANGE REPLICATION SOURCE` usó el marcador literal y la réplica quedó con `Last_IO_Error` (`02_SRV-2/G_MySQL-replicacion/050`, `02_SRV-2/G_MySQL-replicacion/051`). Más adelante la replicación sí funciona: semisíncrona ON y datos iguales en SRV-2 (`02_SRV-2/G_MySQL-replicacion/053`, `02_SRV-2/H_pruebas-BD/055`, `02_SRV-2/H_pruebas-BD/056`), pero **no hay captura del comando corregido**.
- **Cómo arreglarlo:** Tomar en SRV-2 una captura de `SHOW REPLICA STATUS\G` con `Replica_IO_Running: Yes`, `Replica_SQL_Running: Yes` y `Last_IO_Error` vacío. Si no está así: `STOP REPLICA; CHANGE REPLICATION SOURCE TO SOURCE_PASSWORD='Tempest*123'; START REPLICA;`.

### 4. Permisos de los certificados de MySQL

- **Qué pasa:** `chown root:mysql /etc/mysql/tls/*` falló en SRV-1 y SRV-2 porque la carpeta es 750 y el comodín no se expande para sysadmin (`01_SRV-1/F_MySQL-primario/053`, `02_SRV-2/F_MySQL-replica/044`). MySQL arrancó bien (`01_SRV-1/F_MySQL-primario/056`, `02_SRV-2/F_MySQL-replica/047`), pero conviene dejar los permisos como dice la guía. El error venía de la guía.
- **Cómo arreglarlo:** `sudo sh -c 'chown root:mysql /etc/mysql/tls/* && chmod 640 /etc/mysql/tls/*'` y comprobar con `sudo ls -l /etc/mysql/tls`.

### 5. SSH todavía acepta contraseña

- **Qué pasa:** `PasswordAuthentication yes` en SRV-1, SRV-2, réplica, DMZ-1 y DMZ-2 (`01_SRV-1/C_red-y-endurecimiento/017`, `02_SRV-2/C_red-y-endurecimiento/016`, `05_Replica-ZFS/F_endurecimiento/046`, `06_DMZ-1/C_red-y-endurecimiento/018`, `07_DMZ-2/B_red-y-endurecimiento/016`).
- **Cómo arreglarlo:** Cuando estén copiadas las llaves (`ssh-copy-id`), cambiar a `PasswordAuthentication no` y reiniciar ssh. En un laboratorio se puede dejar así mientras tanto, pero hay que anotarlo como desviación.

### 6. Prueba de retención de snapshots sin terminar

- **Qué pasa:** El script `retener.sh` y el cron están puestos (`05_Replica-ZFS/I_retencion/052`, `05_Replica-ZFS/I_retencion/053`), pero la prueba se hizo antes de que existiera el snapshot de las 00:00 (`05_Replica-ZFS/I_retencion/054`).
- **Cómo arreglarlo:** Después de medianoche: `sudo zfs list -t snapshot -r respaldo/tempest | grep _00-00` y `sudo zfs holds <snapshot>` debe mostrar la etiqueta `retencion`.

### 7. CA en el almacén de DMZ-1 y DMZ-2

- **Qué pasa:** `update-ca-certificates` respondió `0 added` (`08_DMZ-servicios/A_certificados/002`, `08_DMZ-servicios/A_certificados/003`). El portal sí conecta a la BD (`08_DMZ-servicios/D_portal-PHP/035`, `08_DMZ-servicios/D_portal-PHP/036`).
- **Cómo arreglarlo:** Comprobar `ls -l /etc/ssl/certs/tempest-ca.pem`; si no existe, revisar que el archivo termine en `.crt` y no tenga fin de línea de Windows (`sudo dos2unix`) y repetir.

### 8. Prueba de falla de disco en TrueNAS

- **Qué pasa:** El disco Truenas_3 quedó conectable en caliente para simular la falla (`04_TrueNAS/A_crear-VM/007`) y el pool tiene repuesto (`04_TrueNAS/D_pool-y-SMB/033`), pero no hay capturas de la prueba.
- **Cómo arreglarlo:** Desconectar Truenas_3 en caliente, capturar el pool DEGRADED, el repuesto entrando (resilver) y el pool de nuevo ONLINE.

### 9. Prueba de publicación desde fuera

- **Qué pasa:** Las reglas NAT de la WAN están creadas (`03_pfSense/F_NAT-publicacion/042`), pero no hay capturas de una prueba desde la red externa.
- **Cómo arreglarlo:** Desde un equipo de la red externa: `curl -vk https://192.168.100.4` y `nc -zv 192.168.100.4 25` / `nc -zv 192.168.100.5 25`.

### 10. Respaldos de MySQL

- **Qué pasa:** Existe el usuario `respaldo` (`01_SRV-1/G_MySQL-usuarios/060`), pero no hay capturas de un volcado programado.
- **Cómo arreglarlo:** Si está en el plan, agregar `mysqldump --single-transaction` en cron con ese usuario y guardar el archivo en el recurso de TrueNAS.

### Detalles que ya quedaron resueltos (para no repetirlos)

- Faltaba el registro A del bastión en la zona (`01_SRV-1/D_DNS-primario/035`); se agregó y se ve en la transferencia AXFR (`02_SRV-2/D_DNS-secundario/037`).
- TrueNAS estaba en America/Los_Angeles; se cambió a America/Bogota (`04_TrueNAS/G_zona-horaria/069`, `04_TrueNAS/G_zona-horaria/070`).
- Keepalived necesitaba la interfaz con nombre `vlan30`: se reescribió netplan en las dos DMZ (`08_DMZ-servicios/F_haproxy-keepalived/055`, `08_DMZ-servicios/F_haproxy-keepalived/056`).
- `grep 112` no muestra la regla VRRP porque iptables la nombra `vrrp`; con `grep -iE 'vrrp|112'` sí aparece (`08_DMZ-servicios/B_paquetes-y-firewall/017`, `08_DMZ-servicios/B_paquetes-y-firewall/018`).
- Al entrar a TrueNAS por `127.0.0.1` el navegador rechaza el certificado; se entra por `truenas.tempest.lab` con la línea en `hosts` (`00_Host/C_confianza-CA/015`, `00_Host/C_confianza-CA/016`).
- `sysctl --system` muestra `promote_secondaries: Invalid argument`; es un aviso normal de Ubuntu y no afecta (`06_DMZ-1/C_red-y-endurecimiento/021`).

## Qué falta para la fase 3

**Servidor de GESTIÓN (10.10.40.10)**

- Crear la VM en la VLAN 40, instalar Ubuntu 20.04 y endurecer igual que los demás (ya existe la entrada `gestion` en el `~/.ssh/config`).
- Instalar el certificado `gestion.crt` de la CA (ya generado en pfSense, está en Descargas).
- Monitoreo: el usuario MySQL `nagios`@10.10.40.10 y el alias `GESTION_SRV` de pfSense ya están creados.
- Centralizar logs (rsyslog ya está instalado en la réplica) y, si está en el plan, los respaldos de MySQL.

**Cliente Debian (VLAN USUARIOS)**

- Instalar Debian, confiar en la CA `Tempest-CA.crt`.
- Probar las reglas ya creadas en pfSense (`03_pfSense/E_reglas/036`): portal `https://portal.tempest.lab`, correo IMAPS 993 y envío 587/465 con un buzón (farid, edgar, johnny o soporte), y el recurso SMB `\\truenas.tempest.lab\compartido` con edgar, johnny o farid.
- Comprobar que el cliente **no** llega a SRV-1, SRV-2 ni a la BD (denegación por defecto).

Antes de la fase 3 conviene cerrar los puntos 1 a 3 de la lista anterior.

## Capturas eliminadas

| N.º | Archivo original | Motivo |
| --- | --- | --- |
| 99 | Captura de pantalla 2026-12-01 235250.png | Repetida: Igual a la 100 (la 100 muestra además el dig del portal) |
| 106 | Captura de pantalla 2026-12-02 002029.png | Error corregido: Certificado mail con mail2 como tipo IP address (corregido en la 107) |
| 110 | Captura de pantalla 2026-12-02 002218.png | Repetida: Lista de certificados igual a la 111 (la 111 está señalada) |
| 135 | Captura de pantalla 2026-12-02 011053.png | Repetida: Mismo contenido que la 136 (RESET MASTER y usuarios repl) |
| 212 | Captura de pantalla 2026-12-02 104501.png | Error corregido: ERR_CERT_COMMON_NAME_INVALID al entrar por IP; en 213 se entra por truenas.tempest.lab con conexión segura |
| 252 | Captura de pantalla 2026-12-02 122606.png | Repetida: su - y apt install sudo; 253 muestra lo mismo más el usermod |
| 255 | Captura de pantalla 2026-12-02 122957.png | Error corregido: Primer sed para activar contrib no cambió nada; corregido en 257 |
| 256 | Captura de pantalla 2026-12-02 123009.png | Error corregido: apt update sin contrib (el sed anterior no funcionó); corregido en 257-258 |
| 271 | Captura de pantalla 2026-12-02 131001.png | Repetida: Llave pública en authorized_keys; 272 muestra lo mismo más el chmod |
| 362 | Captura de pantalla 2026-12-02 234821.png | Error corregido: nano /etc/portal/db.php antes de crear la carpeta; se repite bien en 363 |
| 432 | Captura de pantalla 2026-12-03 114656.png | Repetida: /etc/default/opendkim sin guardar; 433 es el mismo archivo ya guardado |
| 441 | Captura de pantalla 2026-12-03 120739.png | Repetida: Copia temporal de la llave DKIM en dmz1; 443 muestra lo mismo más el rm |

## Lista de capturas por carpeta

### 00_Host · PC anfitrión (Windows de Edgar): SSH por el bastión y confianza en la CA (16)

**A_ssh-config**

- `001_crear-carpeta-.ssh-y-archivo-config-en-el-host-powershell.png` · Crear carpeta .ssh y archivo config en el host (PowerShell)
- `002_archivo-.ssh-config-con-bastion-srv1-srv2-replica-dmz1-dmz2-y-gestion.png` · Archivo ~/.ssh/config con bastion, srv1, srv2, replica, dmz1, dmz2 y gestion
- `003_bloc-de-notas-archivo-guardar-como.png` · Bloc de notas: Archivo > Guardar como
- `004_guardar-config-sin-extension-.txt-utf-8-incluye-pfsense1.png` · Guardar config sin extensión .txt (UTF-8), incluye pfsense1
- `005_permisos-de-.ssh-con-icacls-solo-el-usuario.png` · Permisos de .ssh con icacls (solo el usuario)

**B_bastion-ruta**

- `006_bastion-admin-vlan40-ruta-10.10.0.0-16-via-10.10.40.1-en-etc-network-i.png` · Bastión admin-vlan40: ruta 10.10.0.0/16 vía 10.10.40.1 en /etc/network/interfaces
- `007_bastion-reinicio-de-networking-rtnetlink-file-exists-y-reboot.png` · Bastión: reinicio de networking (RTNETLINK File exists) y reboot

**C_confianza-CA**

- `008_descargas-del-host-certificados-y-llaves-de-la-ca-abrir-tempest-ca.crt.png` · Descargas del host: certificados y llaves de la CA; abrir Tempest-CA.crt
- `009_certificado-tempest-root-ca-valido-2026-2036-instalar-certificado.png` · Certificado Tempest Root CA (válido 2026-2036): Instalar certificado
- `010_asistente-de-importacion-usuario-actual.png` · Asistente de importación: usuario actual
- `011_almacen-entidades-de-certificacion-raiz-de-confianza.png` · Almacén: Entidades de certificación raíz de confianza
- `012_finalizar-la-importacion-de-la-ca-raiz.png` · Finalizar la importación de la CA raíz
- `013_abrir-c-windows-system32-drivers-etc-hosts.png` · Abrir C:\Windows\System32\drivers\etc\hosts
- `014_abrir-hosts-con-bloc-de-notas.png` · Abrir hosts con Bloc de notas
- `015_hosts-127.0.0.1-truenas.tempest.lab.png` · hosts: 127.0.0.1 truenas.tempest.lab
- `016_https-truenas.tempest.lab-8444-con-candado-conexion-segura.png` · https://truenas.tempest.lab:8444 con candado: conexión segura

### 01_SRV-1 · SRV-1 10.10.20.10 (Ubuntu 20.04): DNS primario y MySQL primario (69)

**A_crear-VM**

- `001_vm-srv1-dns-mysql-ubuntu-64-bit-1048-mb.png` · VM Srv1 (DNS + MySQL): Ubuntu 64-bit, 1048 MB
- `002_adaptador-1-red-interna-srv20-intel-pro-1000-mt-permitir-todo.png` · Adaptador 1: red interna srv20, Intel PRO/1000 MT, Permitir todo

**B_instalar-Ubuntu**

- `003_red-ipv4-manual-10.10.20.10-24-gw-y-dns-10.10.20.1-dominio-tempest.lab.png` · Red IPv4 manual 10.10.20.10/24, gw y DNS 10.10.20.1, dominio tempest.lab
- `004_enp0s3-static-10.10.20.10-24.png` · enp0s3 static 10.10.20.10/24
- `005_disco-completo-con-lvm-sin-luks.png` · Disco completo con LVM, sin LUKS
- `006_perfil-administrador-srv1-sysadmin.png` · Perfil: Administrador, srv1, sysadmin
- `007_instalar-servidor-openssh.png` · Instalar servidor OpenSSH

**C_red-y-endurecimiento**

- `008_ip-br-a-ip-route-ping-al-gateway-y-curl-a-archive.ubuntu.com-200-ok.png` · ip -br a, ip route, ping al gateway y curl a archive.ubuntu.com (200 OK)
- `009_ssh-srv1-desde-el-host-por-el-bastion-proxyjump.png` · ssh srv1 desde el host por el bastión (ProxyJump)
- `010_apt-update-y-full-upgrade.png` · apt update y full-upgrade
- `011_instalar-chrony-fail2ban-ufw-curl-vim-needrestart.png` · Instalar chrony, fail2ban, ufw, curl, vim, needrestart
- `012_quitar-snapd.png` · Quitar snapd
- `013_zona-horaria-america-bogota.png` · Zona horaria America/Bogota
- `014_desactivar-cloud-init.png` · Desactivar cloud-init
- `015_ampliar-el-volumen-lvm-a-todo-el-disco-lvextend-r.png` · Ampliar el volumen LVM a todo el disco (lvextend -r)
- `016_chrony-comentar-pool-y-usar-server-10.10.20.1.png` · chrony: comentar pool y usar server 10.10.20.1
- `017_sshd-config.d-10-tempest.conf-passwordauthentication-yes.png` · sshd_config.d/10-tempest.conf (PasswordAuthentication yes)
- `018_sshd-t-y-reinicio-de-ssh.png` · sshd -t y reinicio de ssh
- `019_ufw-deny-incoming-ssh-solo-desde-10.10.40.0-24.png` · ufw: deny incoming, SSH solo desde 10.10.40.0/24
- `020_sysctl-90-tempest.conf.png` · sysctl 90-tempest.conf
- `021_sysctl-system-aplicado.png` · sysctl --system aplicado
- `022_reinicio-de-srv-1.png` · Reinicio de SRV-1
- `023_chronyc-sources-gateway-y-ufw-status-verbose.png` · chronyc sources (gateway) y ufw status verbose
- `024_sshd-t-maxauthtries-permitrootlogin-allowusers.png` · sshd -T: maxauthtries, permitrootlogin, allowusers
- `025_hostnamectl-ip-ruta-y-disco.png` · hostnamectl, ip, ruta y disco

**D_DNS-primario**

- `026_instalar-bind9-bind9utils-y-dnsutils.png` · Instalar bind9, bind9utils y dnsutils
- `027_crear-la-llave-tsig-xfer-key.png` · Crear la llave TSIG xfer-key
- `028_permisos-de-xfer.key-root-bind-640.png` · Permisos de xfer.key (root:bind 640)
- `029_crear-var-log-named.png` · Crear /var/log/named
- `030_editar-named.conf.options.png` · Editar named.conf.options
- `031_named.conf.options-acl-internas-recursion-forwarders-y-log-de-consulta.png` · named.conf.options: ACL internas, recursión, forwarders y log de consultas
- `032_editar-named.conf.local.png` · Editar named.conf.local
- `033_named.conf.local-zonas-tempest.lab-y-10.10.in-addr.arpa-con-tsig.png` · named.conf.local: zonas tempest.lab y 10.10.in-addr.arpa con TSIG
- `034_editar-la-zona-db.tempest.lab.png` · Editar la zona db.tempest.lab
- `035_zona-db.tempest.lab-falta-el-registro-a-de-bastion.png` · Zona db.tempest.lab (falta el registro A de bastion)
- `036_editar-la-zona-inversa-db.10.10.png` · Editar la zona inversa db.10.10
- `037_zona-inversa-db.10.10.png` · Zona inversa db.10.10
- `038_dueno-bind-de-los-archivos-de-zona.png` · Dueño bind de los archivos de zona
- `039_named-checkconf-y-named-checkzone-de-las-dos-zonas-ok.png` · named-checkconf y named-checkzone de las dos zonas (OK)
- `040_ufw-dns-desde-10.10.0.0-16.png` · ufw: DNS desde 10.10.0.0/16
- `041_reiniciar-y-habilitar-named.png` · Reiniciar y habilitar named
- `042_systemctl-status-bind9-zonas-cargadas-y-notificaciones-enviadas.png` · systemctl status bind9: zonas cargadas y notificaciones enviadas
- `043_dig-portal.tempest.lab-y-consulta-inversa-de-truenas.png` · dig portal.tempest.lab y consulta inversa de truenas
- `044_copia-temporal-de-xfer.key-al-home-para-pasarla-a-srv-2.png` · Copia temporal de xfer.key al home para pasarla a SRV-2
- `045_borrar-la-copia-temporal-de-xfer.key.png` · Borrar la copia temporal de xfer.key

**E_pruebas-DNS**

- `046_dig-portal-por-pfsense-por-srv-1-y-por-srv-2-desde-srv-1.png` · dig portal por pfSense, por SRV-1 y por SRV-2 (desde SRV-1)
- `047_named-detenido-en-srv-1-y-la-resolucion-sigue-por-srv-2.png` · named detenido en SRV-1 y la resolución sigue por SRV-2

**F_MySQL-primario**

- `048_ca-instalada-como-confiable-y-san-del-certificado-db.png` · CA instalada como confiable y SAN del certificado db
- `049_instalar-mysql-server.png` · Instalar mysql-server
- `050_mysql-secure-installation-validacion-medium-quitar-anonimos.png` · mysql_secure_installation (validación MEDIUM, quitar anónimos)
- `051_mysql-secure-installation-sin-root-remoto-sin-bd-test-all-done.png` · mysql_secure_installation: sin root remoto, sin BD test (All done)
- `052_detener-mysql-antes-de-configurar.png` · Detener MySQL antes de configurar
- `053_carpetas-keyring-y-tls-copia-de-certificados-chown-falla-el-comodin-no.png` · Carpetas keyring y tls, copia de certificados (chown falla: el comodín no se expande)
- `054_editar-zz-tempest.cnf.png` · Editar zz-tempest.cnf
- `055_zz-tempest.cnf-del-primario-keyring-gtid-cifrado-tls-y-semisincrona.png` · zz-tempest.cnf del primario: keyring, GTID, cifrado, TLS y semisíncrona
- `056_mysql-iniciado-active-running.png` · MySQL iniciado (active running)
- `057_plugins-keyring-file-y-rpl-semi-sync-source-active.png` · Plugins keyring_file y rpl_semi_sync_source ACTIVE

**G_MySQL-usuarios**

- `058_entrar-a-mysql-8.0.42-y-reset-master.png` · Entrar a MySQL 8.0.42 y RESET MASTER
- `059_usuarios-repl-y-app-clave-visible-bd-facturacion-y-permisos.png` · Usuarios repl y app (clave visible), BD facturacion y permisos
- `060_usuarios-respaldo-nagios-y-dba-clave-visible.png` · Usuarios respaldo, nagios y dba (clave visible)
- `061_tabla-facturas-cifrada-y-dos-registros-de-prueba.png` · Tabla facturas cifrada y dos registros de prueba
- `062_ufw-3306-desde-srv-2-dmz-y-gestion.png` · ufw: 3306 desde SRV-2, DMZ y gestión

**H_MySQL-replicacion**

- `063_rpl-semi-sync-source-status-on.png` · Rpl_semi_sync_source_status ON

**I_pruebas-BD**

- `064_strings-sin-texto-legible-y-tabla-con-encryption-y.png` · strings sin texto legible y tabla con ENCRYPTION='Y'
- `065_insert-de-prueba-en-el-primario.png` · INSERT de prueba en el primario
- `066_checksum-table-en-srv-1-3559038259.png` · CHECKSUM TABLE en SRV-1 (3559038259)

**J_DNS-correo**

- `067_srv1-editar-la-zona-var-lib-bind-db.tempest.lab.png` · srv1: editar la zona /var/lib/bind/db.tempest.lab
- `068_zona-mx-10-mail1-y-20-mail2-registros-a-de-todos-los-equipos-spf-dmarc.png` · Zona: MX 10 mail1 y 20 mail2, registros A de todos los equipos, SPF, DMARC y DKIM
- `069_named-checkzone-ok-serial-2026120101-y-rndc-reload.png` · named-checkzone OK (serial 2026120101) y rndc reload

### 02_SRV-2 · SRV-2 10.10.20.11 (Ubuntu 20.04): DNS secundario y MySQL réplica (56)

**A_crear-VM**

- `001_vm-srv2-dns-2-mysql-replica-ubuntu-64-bit-1048-mb.png` · VM Srv2 (DNS 2 + MySQL réplica), Ubuntu 64-bit, 1048 MB
- `002_adaptador-1-red-interna-srv20-permitir-todo.png` · Adaptador 1: red interna srv20, Permitir todo

**B_instalar-Ubuntu**

- `003_red-ipv4-manual-10.10.20.11-24.png` · Red IPv4 manual 10.10.20.11/24
- `004_enp0s3-static-10.10.20.11-24.png` · enp0s3 static 10.10.20.11/24
- `005_disco-completo-con-lvm-sin-luks.png` · Disco completo con LVM, sin LUKS
- `006_perfil-administrador-srv2-sysadmin.png` · Perfil: Administrador, srv2, sysadmin
- `007_instalar-servidor-openssh.png` · Instalar servidor OpenSSH

**C_red-y-endurecimiento**

- `008_ip-ruta-ping-al-gateway-y-a-srv-1-curl-a-archive.ubuntu.com.png` · ip, ruta, ping al gateway y a SRV-1, curl a archive.ubuntu.com
- `009_primer-ssh-srv2-por-el-bastion-huella-aceptada.png` · Primer ssh srv2 por el bastión (huella aceptada)
- `010_apt-update-y-full-upgrade.png` · apt update y full-upgrade
- `011_instalar-chrony-fail2ban-ufw-curl-vim-needrestart.png` · Instalar chrony, fail2ban, ufw, curl, vim, needrestart
- `012_quitar-snapd.png` · Quitar snapd
- `013_zona-horaria-y-desactivar-cloud-init.png` · Zona horaria y desactivar cloud-init
- `014_ampliar-el-volumen-lvm.png` · Ampliar el volumen LVM
- `015_chrony-con-server-10.10.20.1.png` · chrony con server 10.10.20.1
- `016_sshd-config.d-10-tempest.conf-y-reinicio-de-ssh.png` · sshd_config.d/10-tempest.conf y reinicio de ssh
- `017_ufw-ssh-solo-desde-10.10.40.0-24.png` · ufw: SSH solo desde 10.10.40.0/24
- `018_sysctl-90-tempest.conf.png` · sysctl 90-tempest.conf
- `019_sysctl-system-aplicado.png` · sysctl --system aplicado
- `020_reinicio-de-srv-2.png` · Reinicio de SRV-2
- `021_chronyc-sources-y-ufw-status-verbose.png` · chronyc sources y ufw status verbose
- `022_sshd-t-maxauthtries-permitrootlogin-allowusers.png` · sshd -T: maxauthtries, permitrootlogin, allowusers
- `023_hostnamectl-ip-ruta-y-disco.png` · hostnamectl, ip, ruta y disco

**D_DNS-secundario**

- `024_scp-de-xfer.key-de-srv-1-al-host-y-a-srv-2-borrado-del-host.png` · scp de xfer.key de SRV-1 al host y a SRV-2; borrado del host
- `025_instalar-bind9-bind9utils-y-dnsutils.png` · Instalar bind9, bind9utils y dnsutils
- `026_mover-xfer.key-a-etc-bind-con-permisos-root-bind-640.png` · Mover xfer.key a /etc/bind con permisos root:bind 640
- `027_crear-var-log-named.png` · Crear /var/log/named
- `028_editar-named.conf.options.png` · Editar named.conf.options
- `029_named.conf.options-con-listen-on-10.10.20.11.png` · named.conf.options con listen-on 10.10.20.11
- `030_editar-named.conf.local.png` · Editar named.conf.local
- `031_named.conf.local-zonas-slave-con-server-y-llave-tsig.png` · named.conf.local: zonas slave con server y llave TSIG
- `032_named-checkconf-y-ufw-dns-desde-10.10.0.0-16.png` · named-checkconf y ufw DNS desde 10.10.0.0/16
- `033_reiniciar-y-habilitar-named.png` · Reiniciar y habilitar named
- `034_journalctl-transferencia-de-las-dos-zonas-con-tsig-success.png` · journalctl: transferencia de las dos zonas con TSIG (success)
- `035_dig-10.10.20.11-portal.tempest.lab.png` · dig @10.10.20.11 portal.tempest.lab
- `036_axfr-sin-llave-rechazado-transfer-failed.png` · AXFR sin llave rechazado (Transfer failed)
- `037_axfr-con-llave-aceptado-zona-con-bastion.png` · AXFR con llave aceptado (zona con bastion)

**E_pruebas-DNS**

- `038_dig-portal-por-pfsense-por-srv-1-y-por-srv-2-desde-srv-2.png` · dig portal por pfSense, por SRV-1 y por SRV-2 (desde SRV-2)

**F_MySQL-replica**

- `039_ca-instalada-como-confiable-y-san-del-certificado-db.png` · CA instalada como confiable y SAN del certificado db
- `040_instalar-mysql-server.png` · Instalar mysql-server
- `041_mysql-secure-installation-validacion-medium-quitar-anonimos.png` · mysql_secure_installation (validación MEDIUM, quitar anónimos)
- `042_mysql-secure-installation-sin-root-remoto-sin-bd-test-all-done.png` · mysql_secure_installation: sin root remoto, sin BD test (All done)
- `043_detener-mysql-antes-de-configurar.png` · Detener MySQL antes de configurar
- `044_carpetas-keyring-y-tls-copia-de-certificados-chown-falla-el-comodin-no.png` · Carpetas keyring y tls, copia de certificados (chown falla: el comodín no se expande)
- `045_editar-zz-tempest.cnf.png` · Editar zz-tempest.cnf
- `046_zz-tempest.cnf-de-la-replica-read-only-y-semisync-replica.png` · zz-tempest.cnf de la réplica: read_only y semisync_replica
- `047_mysql-iniciado-active-running.png` · MySQL iniciado (active running)
- `048_plugins-keyring-file-y-rpl-semi-sync-replica-active.png` · Plugins keyring_file y rpl_semi_sync_replica ACTIVE

**G_MySQL-replicacion**

- `049_reset-master-en-la-replica-con-super-read-only.png` · RESET MASTER en la réplica con super_read_only
- `050_change-replication-source-contrasena-escrita-como-el-marcador-clave-re.png` · CHANGE REPLICATION SOURCE (contraseña escrita como el marcador <clave-repl>) y START REPLICA
- `051_show-replica-status-conectando-con-last-io-error-y-sin-gtid-recibidos.png` · SHOW REPLICA STATUS: conectando, con Last_IO_Error y sin GTID recibidos
- `052_ufw-3306-desde-srv-1-dmz-y-gestion.png` · ufw: 3306 desde SRV-1, DMZ y gestión
- `053_rpl-semi-sync-replica-status-on.png` · Rpl_semi_sync_replica_status ON

**H_pruebas-BD**

- `054_strings-sin-texto-legible-y-tabla-replicada-con-encryption-y.png` · strings sin texto legible y tabla replicada con ENCRYPTION='Y'
- `055_el-registro-prueba-replica-aparece-en-srv-2.png` · El registro 'Prueba réplica' aparece en SRV-2
- `056_checksum-table-en-srv-2-igual-3559038259.png` · CHECKSUM TABLE en SRV-2 igual (3559038259)

### 03_pfSense · pfSense: DNS, CA, alias, reglas y NAT de publicación (42)

**A_DNS-overrides**

- `001_dashboard-pfsense-1-services-dns-resolver.png` · Dashboard pfSense-1: Services > DNS Resolver
- `002_dns-resolver-seccion-domain-overrides-add.png` · DNS Resolver: sección Domain Overrides > Add
- `003_override-tempest.lab-10.10.20.10-primario-srv-1.png` · Override tempest.lab > 10.10.20.10 (primario SRV-1)
- `004_override-tempest.lab-10.10.20.11-secundario-srv-2.png` · Override tempest.lab > 10.10.20.11 (secundario SRV-2)
- `005_override-10.10.in-addr.arpa-10.10.20.10.png` · Override 10.10.in-addr.arpa > 10.10.20.10
- `006_override-10.10.in-addr.arpa-10.10.20.11.png` · Override 10.10.in-addr.arpa > 10.10.20.11
- `007_apply-changes-del-dns-resolver.png` · Apply Changes del DNS Resolver

**B_CA-y-certificados**

- `008_menu-system-certificates.png` · Menú System > Certificates
- `009_crear-la-ca-interna-tempest-ca-rsa-4096-sha256-3650-dias.png` · Crear la CA interna Tempest-CA (RSA 4096, SHA256, 3650 días)
- `010_pestana-certificates-add-sign.png` · Pestaña Certificates > Add/Sign
- `011_certificado-db-db.tempest.lab-san-srv1-srv2-e-ip.png` · Certificado db (db.tempest.lab, SAN srv1, srv2 e IP)
- `012_certificado-portal-portal.tempest.lab-ip-10.10.30.100.png` · Certificado portal (portal.tempest.lab, IP 10.10.30.100)
- `013_certificado-mail-mail1.tempest.lab-san-fqdn-mail2.tempest.lab.png` · Certificado mail (mail1.tempest.lab, SAN FQDN mail2.tempest.lab)
- `014_certificado-truenas-truenas.tempest.lab-ip-10.10.20.30.png` · Certificado truenas (truenas.tempest.lab, IP 10.10.20.30)
- `015_certificado-gestion-gestion.tempest.lab-ip-10.10.40.10.png` · Certificado gestion (gestion.tempest.lab, IP 10.10.40.10)
- `016_lista-de-los-5-certificados-con-los-botones-de-exportar-senalados.png` · Lista de los 5 certificados con los botones de exportar señalados
- `017_exportar-el-certificado-de-la-ca.png` · Exportar el certificado de la CA

**C_repartir-certificados**

- `018_scp-de-tempest-ca.crt-db.crt-y-db.key-a-srv-1-y-srv-2.png` · scp de Tempest-CA.crt, db.crt y db.key a SRV-1 y SRV-2

**D_alias**

- `019_dashboard-pfsense-2.7.2-usuario-tempest-desde-10.10.40.50-firewall-ali.png` · Dashboard pfSense 2.7.2 (usuario Tempest desde 10.10.40.50) > Firewall > Aliases
- `020_alias-dmz-web-10.10.30.11-y-10.10.30.12.png` · Alias DMZ_WEB: 10.10.30.11 y 10.10.30.12
- `021_alias-portal-vip-10.10.30.100.png` · Alias PORTAL_VIP: 10.10.30.100
- `022_alias-srv-db-10.10.20.10-y-10.10.20.11.png` · Alias SRV_DB: 10.10.20.10 y 10.10.20.11
- `023_alias-truenas-10.10.20.30.png` · Alias TRUENAS: 10.10.20.30
- `024_alias-mail1-10.10.30.11.png` · Alias MAIL1: 10.10.30.11
- `025_alias-gestion-srv-10.10.40.10.png` · Alias GESTION_SRV: 10.10.40.10
- `026_alias-de-puertos-correo-cliente-465-587-993.png` · Alias de puertos CORREO_CLIENTE: 465, 587, 993
- `027_lista-de-alias-ip-incluye-red-privada-y-apply-changes.png` · Lista de alias IP (incluye RED_PRIVADA) y Apply Changes
- `028_alias-de-puertos-correo-cliente-y-puertos-web-80-443.png` · Alias de puertos: CORREO_CLIENTE y PUERTOS_WEB (80, 443)

**E_reglas**

- `029_firewall-rules.png` · Firewall > Rules
- `030_reglas-dmz-dns-ntp-ping-salida-web-portal-a-bd-3306-por-tls-con-trafic.png` · Reglas DMZ: DNS, NTP, ping, salida web, portal a BD 3306 por TLS (con tráfico) y bloqueo por defecto
- `031_regla-dmz-dmz-web-a-srv-db-puerto-3306-portal-a-bd-por-tls.png` · Regla DMZ: DMZ_WEB a SRV_DB puerto 3306 (Portal a BD por TLS)
- `032_reglas-usuarios-correo-a-mail1-portal-a-portal-vip-y-smb-445-a-truenas.png` · Reglas USUARIOS: correo a MAIL1, portal a PORTAL_VIP y SMB 445 a TRUENAS
- `033_regla-usuarios-a-mail1-puertos-correo-cliente.png` · Regla USUARIOS a MAIL1 puertos CORREO_CLIENTE
- `034_regla-usuarios-a-portal-vip-puertos-puertos-web.png` · Regla USUARIOS a PORTAL_VIP puertos PUERTOS_WEB
- `035_regla-usuarios-a-truenas-puerto-445-smb.png` · Regla USUARIOS a TRUENAS puerto 445 (SMB)
- `036_reglas-usuarios-completas-y-apply-changes.png` · Reglas USUARIOS completas y Apply Changes

**F_NAT-publicacion**

- `037_pfsense-firewall-nat.png` · pfSense > Firewall > NAT
- `038_port-forward-vacio-add.png` · Port Forward vacío > Add
- `039_nat-wan-192.168.100.4-443-a-la-vip-del-portal-10.10.30.100-443.png` · NAT WAN 192.168.100.4:443 a la VIP del portal 10.10.30.100:443
- `040_nat-wan-192.168.100.4-25-a-mail1-10.10.30.11-25-mx-10.png` · NAT WAN 192.168.100.4:25 a mail1 10.10.30.11:25 (MX 10)
- `041_nat-wan-192.168.100.5-25-a-mail2-10.10.30.12-25-mx-20.png` · NAT WAN 192.168.100.5:25 a mail2 10.10.30.12:25 (MX 20)
- `042_tres-reglas-de-port-forward-y-apply-changes.png` · Tres reglas de Port Forward y Apply Changes

### 04_TrueNAS · TrueNAS SCALE 10.10.20.30: pool cifrado, SMB, snapshots y replicación (70)

**A_crear-VM**

- `001_vm-truenas-tipo-other-64-bit-4048-mb.png` · VM TrueNAS: tipo Other 64-bit, 4048 MB
- `002_sistema-i-o-apic-y-efi-activados.png` · Sistema: I/O APIC y EFI activados
- `003_agregar-controlador-ahci-sata.png` · Agregar controlador AHCI (SATA)
- `004_crear-discos-de-datos-de-50-gb.png` · Crear discos de datos de 50 GB
- `005_controlador-ahci-con-truenas-1-a-truenas-4-e-iso-truenas-scale-25.10.3.png` · Controlador AHCI con Truenas_1 a Truenas_4 e ISO TrueNAS-SCALE-25.10.3.1
- `006_adaptador-1-red-interna-srv20-permitir-todo.png` · Adaptador 1: red interna srv20, Permitir todo
- `007_truenas-3-conectable-en-caliente-para-simular-la-falla.png` · Truenas_3 conectable en caliente (para simular la falla)

**B_instalar**

- `008_grub-start-truenas-scale-installation.png` · GRUB: Start TrueNAS SCALE Installation
- `009_console-setup-25.10.3.1-install-upgrade.png` · Console Setup 25.10.3.1: Install/Upgrade
- `010_destino-disco-sda.png` · Destino: disco sda
- `011_autenticacion-web-usuario-truenas-admin.png` · Autenticación web: usuario truenas_admin
- `012_contrasena-de-truenas-admin.png` · Contraseña de truenas_admin
- `013_progreso-de-la-instalacion.png` · Progreso de la instalación
- `014_instalacion-exitosa-en-sda.png` · Instalación exitosa en sda
- `015_reiniciar-el-sistema.png` · Reiniciar el sistema

**C_red**

- `016_menu-de-consola-1-configure-network-interfaces.png` · Menú de consola: 1) Configure network interfaces
- `017_interfaz-enp0s3-sin-ip.png` · Interfaz enp0s3 sin IP
- `018_alias-10.10.20.30-24.png` · Alias 10.10.20.30/24
- `019_enp0s3-sin-dhcp-con-alias-10.10.20.30-24.png` · enp0s3 sin DHCP con alias 10.10.20.30/24
- `020_cambios-pendientes-aplicar-con-a.png` · Cambios pendientes: aplicar con a
- `021_enp0s3-con-10.10.20.30-24-aplicado.png` · enp0s3 con 10.10.20.30/24 aplicado
- `022_menu-de-consola-2-configure-network-settings.png` · Menú de consola: 2) Configure network settings
- `023_hostname-truenas-dominio-tempest.lab-gateway-y-dns-10.10.20.1.png` · hostname truenas, dominio tempest.lab, gateway y DNS 10.10.20.1
- `024_interfaz-web-en-http-s-10.10.20.30.png` · Interfaz web en http(s)://10.10.20.30

**D_pool-y-SMB**

- `025_inicio-de-sesion-web-por-el-tunel-127.0.0.1-8444.png` · Inicio de sesión web por el túnel (127.0.0.1:8444)
- `026_dashboard-truenas-25.10.3.1-ip-10.10.20.30.png` · Dashboard: TrueNAS 25.10.3.1, IP 10.10.20.30
- `027_storage-create-pool.png` · Storage: Create Pool
- `028_pool-tanque-con-cifrado-aes-256-gcm.png` · Pool tanque con cifrado AES-256-GCM
- `029_data-raidz1-de-3-discos-de-50-gib.png` · Data: RAIDZ1 de 3 discos de 50 GiB
- `030_spare-1-disco-de-50-gib.png` · Spare: 1 disco de 50 GiB
- `031_revision-raidz1-3-discos-1-repuesto-100-gib.png` · Revisión: RAIDZ1 3 discos + 1 repuesto, 100 GiB
- `032_aviso-descargar-la-llave-de-cifrado-del-pool.png` · Aviso: descargar la llave de cifrado del pool
- `033_pool-tanque-creado-raidz1-spare-sano-scrub-los-domingos.png` · Pool tanque creado: RAIDZ1 + spare, sano, scrub los domingos
- `034_datasets-add-dataset-sobre-tanque.png` · Datasets: Add Dataset sobre tanque
- `035_dataset-compartido-con-preset-smb-y-recurso-smb.png` · Dataset compartido con preset SMB y recurso SMB
- `036_iniciar-el-servicio-smb-automaticamente.png` · Iniciar el servicio SMB automáticamente
- `037_credentials-users.png` · Credentials > Users
- `038_usuario-edgar-con-acceso-smb.png` · Usuario edgar con acceso SMB
- `039_usuario-johnny-con-acceso-smb.png` · Usuario johnny con acceso SMB
- `040_usuario-farid-con-acceso-smb.png` · Usuario farid con acceso SMB
- `041_shares-recurso-smb-compartido-activo-running.png` · Shares: recurso SMB compartido activo (RUNNING)
- `042_system-services.png` · System > Services
- `043_services-smb-en-ejecucion-e-inicio-automatico.png` · Services: SMB en ejecución e inicio automático

**E_certificado-snapshots**

- `044_credentials-certificates.png` · Credentials > Certificates
- `045_certificados-solo-truenas-default-import.png` · Certificados: solo truenas_default (Import)
- `046_import-certificate-nombre-truenas-se-pega-truenas.crt-firmado-por-temp.png` · Import Certificate: nombre truenas, se pega truenas.crt firmado por Tempest-CA
- `047_import-certificate-se-pega-la-llave-privada-truenas.key.png` · Import Certificate: se pega la llave privada truenas.key
- `048_certificado-truenas-importado-cn-truenas.tempest.lab-san-10.10.20.30-v.png` · Certificado truenas importado (CN truenas.tempest.lab, SAN 10.10.20.30, vence 2028-01-03)
- `049_system-general-settings.png` · System > General Settings
- `050_general-settings-gui-usaba-truenas-default.png` · General Settings: GUI usaba truenas_default
- `051_gui-settings-certificado-truenas-redireccion-http-a-https.png` · GUI Settings: certificado truenas + redirección HTTP a HTTPS
- `052_confirmar-reinicio-del-servicio-web.png` · Confirmar reinicio del servicio web
- `053_storage-dashboard-tanque-sano-scrub-programado-domingo-00-00.png` · Storage Dashboard: tanque sano, scrub programado domingo 00:00
- `054_configure-scheduled-scrub-domingos-umbral-7-dias.png` · Configure Scheduled Scrub: domingos, umbral 7 días
- `055_data-protection-periodic-snapshot-tasks-add.png` · Data Protection > Periodic Snapshot Tasks > Add
- `056_snapshot-cada-hora-de-tanque-compartido-recursivo-retencion-2-semanas.png` · Snapshot cada hora de tanque/compartido, recursivo, retención 2 semanas

**F_replicacion-ZFS**

- `057_credentials-backup-credentials.png` · Credentials > Backup Credentials
- `058_ssh-keypair-replica-key-generado-llave-privada-visible.png` · SSH Keypair replica-key generado (llave privada visible)
- `059_backup-credentials-replica-key-creada-ssh-connections-add.png` · Backup Credentials: replica-key creada; SSH Connections > Add
- `060_nueva-conexion-ssh-replica-conexion-a-root-10.10.20.31-22-con-replica.png` · Nueva conexión SSH replica-conexion a root@10.10.20.31:22 con replica-key
- `061_data-protection-replication-tasks-add.png` · Data Protection > Replication Tasks > Add
- `062_asistente-tanque-compartido-a-respaldo-tempest-compartido-por-replica.png` · Asistente: tanque/compartido a respaldo/tempest/compartido por replica-conexion
- `063_asistente-when-programacion-diaria-por-defecto-retencion-never-delete.png` · Asistente (When): programación diaria por defecto, retención Never Delete
- `064_programacion-personalizada-minuto-5-de-cada-hora.png` · Programación personalizada: minuto 5 de cada hora
- `065_programacion-final-a-los-5-minutos-de-cada-hora.png` · Programación final: a los 5 minutos de cada hora
- `066_tarea-de-replicacion-creada-pending.png` · Tarea de replicación creada (PENDING)
- `067_replicacion-tanque-compartido-success.png` · Replicación tanque/compartido: SUCCESS

**G_zona-horaria**

- `068_system-general-settings.png` · System > General Settings
- `069_localization-zona-horaria-america-los-angeles.png` · Localization: zona horaria America/Los_Angeles
- `070_localization-cambiar-a-america-bogota.png` · Localization: cambiar a America/Bogota

### 05_Replica-ZFS · Réplica ZFS 10.10.20.31 (Debian 13): respaldo de TrueNAS (55)

**A_crear-VM**

- `001_vm-replica-zfs-debian-64-bit-1048-mb.png` · VM Replica (ZFS): Debian 64-bit, 1048 MB
- `002_almacenamiento-iso-debian-13-netinst-2-discos-sata.png` · Almacenamiento: ISO Debian 13 netinst + 2 discos SATA
- `003_red-red-interna-srv20.png` · Red: red interna srv20

**B_instalar-Debian**

- `004_menu-del-instalador-debian-13-install.png` · Menú del instalador Debian 13: Install
- `005_idioma-espanol.png` · Idioma español
- `006_ubicacion-colombia.png` · Ubicación Colombia
- `007_teclado-latinoamericano.png` · Teclado latinoamericano
- `008_configurar-la-red-manualmente.png` · Configurar la red manualmente
- `009_ip-10.10.20.31-24.png` · IP 10.10.20.31/24
- `010_pasarela-10.10.20.1.png` · Pasarela 10.10.20.1
- `011_dns-10.10.20.1.png` · DNS 10.10.20.1
- `012_nombre-de-la-maquina-replica.png` · Nombre de la máquina: replica
- `013_dominio-tempest.lab.png` · Dominio tempest.lab
- `014_clave-de-root.png` · Clave de root
- `015_confirmar-clave-de-root.png` · Confirmar clave de root
- `016_nombre-completo-del-usuario-sysadmin.png` · Nombre completo del usuario: sysadmin
- `017_usuario-sysadmin.png` · Usuario: sysadmin
- `018_clave-de-sysadmin.png` · Clave de sysadmin
- `019_confirmar-clave-de-sysadmin.png` · Confirmar clave de sysadmin
- `020_particionado-guiado-todo-el-disco.png` · Particionado guiado, todo el disco
- `021_disco-del-sistema-sda-sdb-queda-libre-para-zfs.png` · Disco del sistema: sda (sdb queda libre para ZFS)
- `022_todos-los-ficheros-en-una-particion.png` · Todos los ficheros en una partición
- `023_resumen-sda-ext4-swap-sdb-sin-tocar.png` · Resumen: sda ext4 + swap, sdb sin tocar
- `024_escribir-los-cambios-en-el-disco.png` · Escribir los cambios en el disco
- `025_no-analizar-mas-medios.png` · No analizar más medios
- `026_pais-de-la-replica-estados-unidos.png` · País de la réplica: Estados Unidos
- `027_replica-deb.debian.org.png` · Réplica deb.debian.org
- `028_proxy-http-en-blanco.png` · Proxy HTTP en blanco
- `029_programas-solo-ssh-server-y-utilidades-estandar.png` · Programas: solo SSH server y utilidades estándar
- `030_instalar-grub-en-el-disco-principal.png` · Instalar GRUB en el disco principal
- `031_grub-en-dev-sda.png` · GRUB en /dev/sda
- `032_instalacion-completada.png` · Instalación completada

**C_acceso-y-sudo**

- `033_primer-inicio-login-sysadmin-ip-a-muestra-10.10.20.31-24.png` · Primer inicio: login sysadmin, ip a muestra 10.10.20.31/24
- `034_ssh-replica-desde-el-host-por-el-bastion-johnny-127.0.0.1-y-luego-sysa.png` · ssh replica desde el host por el bastión (johnny@127.0.0.1 y luego sysadmin@10.10.20.31)
- `035_como-root-instalar-sudo-y-usermod-ag-sudo-sysadmin.png` · Como root: instalar sudo y usermod -aG sudo sysadmin
- `036_nueva-sesion-sysadmin-ya-pertenece-al-grupo-sudo.png` · Nueva sesión: sysadmin ya pertenece al grupo sudo

**D_ZFS-instalar**

- `037_sed-corregido-contrib-activado-en-sources.list.png` · sed corregido: contrib activado en sources.list
- `038_apt-update-con-contrib-zfs-dkms-2.3.9-disponible.png` · apt update con contrib; zfs-dkms 2.3.9 disponible
- `039_apt-install-linux-headers-amd64-zfs-dkms-zfsutils-linux.png` · apt install linux-headers-amd64 zfs-dkms zfsutils-linux
- `040_aviso-de-licencias-cddl-gpl-de-zfs-dkms-aceptar.png` · Aviso de licencias CDDL/GPL de zfs-dkms: Aceptar
- `041_modprobe-zfs-zfs-2.3.9-cargado.png` · modprobe zfs: zfs-2.3.9 cargado

**E_pool-respaldo**

- `042_zpool-create-respaldo-dev-sdb-dataset-respaldo-tempest-readonly-instal.png` · zpool create respaldo /dev/sdb, dataset respaldo/tempest readonly; instalar chrony, ufw, rsyslog

**F_endurecimiento**

- `043_abrir-etc-chrony-chrony.conf.png` · Abrir /etc/chrony/chrony.conf
- `044_chrony-contra-pfsense-10.10.20.1-sincronizado.png` · chrony contra pfSense 10.10.20.1 sincronizado (^*)
- `045_chrony.conf-con-el-pool-de-debian-comentado.png` · chrony.conf con el pool de Debian comentado
- `046_sshd-permitrootlogin-no-root-solo-con-llave-desde-10.10.20.30-password.png` · sshd: PermitRootLogin no; root solo con llave desde 10.10.20.30; PasswordAuthentication yes
- `047_ufw-ssh-solo-desde-truenas-10.10.20.30-y-la-red-de-gestion-10.10.40.0.png` · ufw: SSH solo desde TrueNAS 10.10.20.30 y la red de gestión 10.10.40.0/24

**G_llave-TrueNAS**

- `048_crear-root-.ssh-con-permisos-700.png` · Crear /root/.ssh con permisos 700
- `049_llave-publica-de-truenas-en-root-.ssh-authorized-keys-con-from-10.10.2.png` · Llave pública de TrueNAS en /root/.ssh/authorized_keys con from="10.10.20.30" y chmod 600

**H_verificacion**

- `050_snapshot-recibido-en-respaldo-tempest-compartido-cifrado-aes-256-gcm-c.png` · Snapshot recibido en respaldo/tempest/compartido; cifrado aes-256-gcm con llave no disponible (reposo cifrado)

**I_retencion**

- `051_abrir-usr-local-sbin-retener.sh.png` · Abrir /usr/local/sbin/retener.sh
- `052_retener.sh-hold-de-14-dias-sobre-los-snapshots-de-las-00-00.png` · retener.sh: hold de 14 días sobre los snapshots de las 00:00
- `053_chmod-750-y-cron-etc-cron.d-retencion-al-minuto-15-de-cada-hora.png` · chmod 750 y cron /etc/cron.d/retencion al minuto 15 de cada hora
- `054_prueba-de-hold-destroy-el-snapshot-de-las-00-00-del-04-12-aun-no-exist.png` · Prueba de hold/destroy: el snapshot de las 00:00 del 04-12 aún no existía (prueba pendiente)

**J_consulta-DKIM**

- `055_dig-txt-s2026.-domainkey-desde-replica-el-registro-dkim-resuelve.png` · dig TXT s2026._domainkey desde replica: el registro DKIM resuelve

### 06_DMZ-1 · DMZ-1 10.10.30.11 (Ubuntu 20.04): instalación y endurecimiento (25)

**A_crear-VM**

- `001_vm-dmz1-web-1-correo-mx1-ubuntu-64-bit-1048-mb.png` · VM Dmz1 (WEB 1 + Correo MX1): Ubuntu 64-bit, 1048 MB
- `002_red-red-interna-trunk-vlan-etiquetada-dentro-de-la-vm.png` · Red: red interna trunk (VLAN etiquetada dentro de la VM)

**B_instalar-Ubuntu**

- `003_instalador-enp0s3-add-a-vlan-tag.png` · Instalador: enp0s3 > Add a VLAN tag
- `004_vlan-30-sobre-enp0s3.png` · VLAN 30 sobre enp0s3
- `005_enp0s3-sin-ip-desactivado.png` · enp0s3 sin IP (Desactivado)
- `006_enp0s3.30-manual-10.10.30.11-24-gw-y-dns-10.10.30.1-dominio-tempest.la.png` · enp0s3.30 manual: 10.10.30.11/24, gw y DNS 10.10.30.1, dominio tempest.lab
- `007_resumen-de-red-enp0s3.30-estatica-10.10.30.11-24.png` · Resumen de red: enp0s3.30 estática 10.10.30.11/24
- `008_disco-completo-con-lvm.png` · Disco completo con LVM
- `009_perfil-servidor-dmz1-usuario-sysadmin.png` · Perfil: servidor dmz1, usuario sysadmin
- `010_instalar-openssh-server.png` · Instalar OpenSSH server

**C_red-y-endurecimiento**

- `011_ssh-dmz1-desde-el-host-por-el-bastion-ubuntu-20.04.6.png` · ssh dmz1 desde el host por el bastión: Ubuntu 20.04.6
- `012_apt-update-y-full-upgrade.png` · apt update y full-upgrade
- `013_instalar-chrony-fail2ban-ufw-curl-vim-y-needrestart.png` · Instalar chrony, fail2ban, ufw, curl, vim y needrestart
- `014_quitar-snapd.png` · Quitar snapd
- `015_zona-horaria-america-bogota-y-cloud-init-desactivado.png` · Zona horaria America/Bogota y cloud-init desactivado
- `016_lvextend-lv-raiz-de-14-a-28-gib.png` · lvextend: LV raíz de 14 a 28 GiB
- `017_chrony-contra-la-puerta-de-enlace-10.10.30.1.png` · chrony contra la puerta de enlace 10.10.30.1
- `018_sshd-10-tempest.conf-sin-root-maxauthtries-3-allowusers-sysadmin-passw.png` · sshd 10-tempest.conf: sin root, MaxAuthTries 3, AllowUsers sysadmin; PasswordAuthentication yes
- `019_ufw-entrada-denegada-salvo-ssh-desde-gestion-10.10.40.0-24.png` · ufw: entrada denegada salvo SSH desde gestión 10.10.40.0/24
- `020_sysctl-90-tempest.conf-rp-filter-sin-redirects-log-martians-syncookies.png` · sysctl 90-tempest.conf: rp_filter, sin redirects, log_martians, syncookies
- `021_sysctl-system-aplicado-aviso-inofensivo-de-promote-secondaries.png` · sysctl --system aplicado (aviso inofensivo de promote_secondaries)
- `022_sudo-reboot.png` · sudo reboot

**D_verificacion**

- `023_tras-reiniciar-chrony-sincronizado-con-gateway-y-ufw-activo-22-tcp-des.png` · Tras reiniciar: chrony sincronizado con _gateway y ufw activo (22/tcp desde 10.10.40.0/24)
- `024_sshd-t-maxauthtries-3-permitrootlogin-no-allowusers-sysadmin.png` · sshd -T: maxauthtries 3, permitrootlogin no, allowusers sysadmin
- `025_hostnamectl-ip-ruta-y-disco-dmz1-10.10.30.11-24-en-enp0s3.30-28-gb.png` · hostnamectl, ip, ruta y disco: dmz1 10.10.30.11/24 en enp0s3.30, 28 GB

### 07_DMZ-2 · DMZ-2 10.10.30.12 (Ubuntu 20.04): instalación y endurecimiento (23)

**A_instalar-Ubuntu**

- `001_enp0s3-sin-ip-desactivado.png` · enp0s3 sin IP (Desactivado)
- `002_enp0s3-add-a-vlan-tag.png` · enp0s3 > Add a VLAN tag
- `003_vlan-30-sobre-enp0s3.png` · VLAN 30 sobre enp0s3
- `004_enp0s3.30-edit-ipv4.png` · enp0s3.30 > Edit IPv4
- `005_enp0s3.30-manual-10.10.30.12-24-gw-y-dns-10.10.30.1-dominio-tempest.la.png` · enp0s3.30 manual: 10.10.30.12/24, gw y DNS 10.10.30.1, dominio tempest.lab
- `006_disco-completo-con-lvm.png` · Disco completo con LVM
- `007_perfil-servidor-dmz2-usuario-sysadmin.png` · Perfil: servidor dmz2, usuario sysadmin
- `008_instalar-openssh-server.png` · Instalar OpenSSH server

**B_red-y-endurecimiento**

- `009_ssh-dmz2-desde-el-host-por-el-bastion-ubuntu-20.04.6.png` · ssh dmz2 desde el host por el bastión: Ubuntu 20.04.6
- `010_apt-update-y-full-upgrade.png` · apt update y full-upgrade
- `011_quitar-snapd.png` · Quitar snapd
- `012_zona-horaria-america-bogota-y-cloud-init-desactivado.png` · Zona horaria America/Bogota y cloud-init desactivado
- `013_lvextend-lv-raiz-de-14-a-28-gib.png` · lvextend: LV raíz de 14 a 28 GiB
- `014_instalar-chrony-fail2ban-ufw-curl-vim-y-needrestart.png` · Instalar chrony, fail2ban, ufw, curl, vim y needrestart
- `015_chrony-contra-la-puerta-de-enlace-10.10.30.1.png` · chrony contra la puerta de enlace 10.10.30.1
- `016_sshd-10-tempest.conf-sin-root-maxauthtries-3-allowusers-sysadmin-passw.png` · sshd 10-tempest.conf: sin root, MaxAuthTries 3, AllowUsers sysadmin; PasswordAuthentication yes
- `017_ufw-entrada-denegada-salvo-ssh-desde-gestion-10.10.40.0-24.png` · ufw: entrada denegada salvo SSH desde gestión 10.10.40.0/24
- `018_sysctl-90-tempest.conf.png` · sysctl 90-tempest.conf
- `019_sysctl-system-aplicado-aviso-inofensivo-de-promote-secondaries.png` · sysctl --system aplicado (aviso inofensivo de promote_secondaries)
- `020_sudo-reboot.png` · sudo reboot

**C_verificacion**

- `021_tras-reiniciar-chrony-sincronizado-y-ufw-activo.png` · Tras reiniciar: chrony sincronizado y ufw activo
- `022_sshd-t-maxauthtries-3-permitrootlogin-no-allowusers-sysadmin.png` · sshd -T: maxauthtries 3, permitrootlogin no, allowusers sysadmin
- `023_hostnamectl-ip-ruta-y-disco-dmz2-10.10.30.12-24-en-enp0s3.30-28-gb.png` · hostnamectl, ip, ruta y disco: dmz2 10.10.30.12/24 en enp0s3.30, 28 GB

### 08_DMZ-servicios · Servicios de la DMZ en DMZ-1 y DMZ-2: portal, HAProxy, Keepalived y correo (100)

**A_certificados**

- `001_scp-desde-el-host-tempest-ca-portal-y-mail-crt-key-a-tmp-de-dmz1-y-dmz.png` · scp desde el host: Tempest-CA, portal y mail (crt + key) a /tmp de dmz1 y dmz2
- `002_dmz1-ca-en-el-almacen-del-sistema-portal.tempest.lab-san-10.10.30.100.png` · dmz1: CA en el almacén del sistema; portal.tempest.lab (SAN 10.10.30.100) y mail1/mail2, vencen 2028-01-04
- `003_dmz2-lo-mismo-que-dmz1.png` · dmz2: lo mismo que dmz1

**B_paquetes-y-firewall**

- `004_dmz1-instalar-apache2-php-haproxy-keepalived-y-mysql-client.png` · dmz1: instalar apache2, PHP, haproxy, keepalived y mysql-client
- `005_dmz2-instalar-los-mismos-paquetes.png` · dmz2: instalar los mismos paquetes
- `006_dmz1-ufw-443-abierto-80-desde-10.10.0.0-16-8080-desde-la-dmz.png` · dmz1 ufw: 443 abierto, 80 desde 10.10.0.0/16, 8080 desde la DMZ
- `007_dmz2-ufw-mismas-reglas.png` · dmz2 ufw: mismas reglas
- `008_dmz1-permitir-vrrp-protocolo-112-de-la-dmz-en-before.rules.png` · dmz1: permitir VRRP (protocolo 112) de la DMZ en before.rules
- `009_dmz2-permitir-vrrp-en-before.rules.png` · dmz2: permitir VRRP en before.rules
- `010_dmz2-before.rules-con-la-regla-vrrp-antes-de-commit.png` · dmz2: before.rules con la regla VRRP antes de COMMIT
- `011_dmz1-ufw-reload-grep-112-vacio-porque-iptables-lo-muestra-como-vrrp-ve.png` · dmz1: ufw reload (grep 112 vacío porque iptables lo muestra como vrrp; ver 354)
- `012_dmz2-ufw-reload-grep-112-vacio-ver-355.png` · dmz2: ufw reload (grep 112 vacío; ver 355)
- `013_dmz1-ip-nonlocal-bind-1-para-la-vip.png` · dmz1: ip_nonlocal_bind=1 para la VIP
- `014_dmz2-ip-nonlocal-bind-1-para-la-vip.png` · dmz2: ip_nonlocal_bind=1 para la VIP
- `015_dmz1-sysctl-system.png` · dmz1: sysctl --system
- `016_dmz2-sysctl-system.png` · dmz2: sysctl --system
- `017_dmz1-reglas-ufw-numeradas-y-vrrp-aceptado.png` · dmz1: reglas ufw numeradas y VRRP aceptado
- `018_dmz2-reglas-ufw-numeradas-y-vrrp-aceptado.png` · dmz2: reglas ufw numeradas y VRRP aceptado

**C_apache**

- `019_dmz1-apache-escucha-en-8080-y-se-desactiva-000-default.png` · dmz1: Apache escucha en 8080 y se desactiva 000-default
- `020_dmz2-apache-escucha-en-8080-y-se-desactiva-000-default.png` · dmz2: Apache escucha en 8080 y se desactiva 000-default
- `021_dmz1-servertokens-prod-serversignature-off-y-carpeta-var-www-portal.png` · dmz1: ServerTokens Prod, ServerSignature Off y carpeta /var/www/portal
- `022_dmz2-servertokens-prod-serversignature-off-y-carpeta-var-www-portal.png` · dmz2: ServerTokens Prod, ServerSignature Off y carpeta /var/www/portal
- `023_dmz1-virtualhost-portal.tempest.lab-en-8080-activado.png` · dmz1: VirtualHost portal.tempest.lab en *:8080 activado
- `024_dmz2-virtualhost-portal.tempest.lab-en-8080-activado.png` · dmz2: VirtualHost portal.tempest.lab en *:8080 activado

**D_portal-PHP**

- `025_dmz1-crear-etc-portal-root-www-data-750-y-editar-db.php.png` · dmz1: crear /etc/portal (root:www-data 750) y editar db.php
- `026_dmz2-crear-etc-portal-y-editar-db.php.png` · dmz2: crear /etc/portal y editar db.php
- `027_dmz1-db.php-host-db.tempest.lab-usuario-app-clave-tempest-123-base-fac.png` · dmz1 db.php: host db.tempest.lab, usuario app, clave Tempest*123, base facturacion
- `028_dmz2-db.php-mismos-datos-de-conexion.png` · dmz2 db.php: mismos datos de conexión
- `029_dmz1-db.php-640-root-www-data-www-data-lo-lee-y-sysadmin-no.png` · dmz1: db.php 640 root:www-data; www-data lo lee y sysadmin no
- `030_dmz2-db.php-640-root-www-data-www-data-lo-lee-y-sysadmin-no.png` · dmz2: db.php 640 root:www-data; www-data lo lee y sysadmin no
- `031_dmz1-editar-var-www-portal-index.php.png` · dmz1: editar /var/www/portal/index.php
- `032_dmz1-index.php-conexion-tls-a-mysql-con-tempest-ca.pem-y-tabla-de-fact.png` · dmz1 index.php: conexión TLS a MySQL con tempest-ca.pem y tabla de facturas
- `033_dmz2-editar-var-www-portal-index.php.png` · dmz2: editar /var/www/portal/index.php
- `034_dmz2-index.php-mismo-contenido.png` · dmz2 index.php: mismo contenido
- `035_dmz1-salud.html-y-ca-publicada-curl-local-muestra-atendido-por-dmz1-y.png` · dmz1: salud.html y CA publicada; curl local muestra "Atendido por dmz1" y la tabla de facturas (conecta a la BD)
- `036_dmz2-lo-mismo-atendido-por-dmz2.png` · dmz2: lo mismo, "Atendido por dmz2"

**E_sincronizacion**

- `037_dmz2-usuario-websync-dueno-de-var-www-portal-allowusers-sysadmin-websy.png` · dmz2: usuario websync dueño de /var/www/portal, AllowUsers sysadmin websync, SSH desde dmz1
- `038_dmz1-llave-ed25519-root-.ssh-sync-dmz2.png` · dmz1: llave ed25519 /root/.ssh/sync_dmz2
- `039_dmz1-llave-publica-sync-dmz2.pub.png` · dmz1: llave pública sync_dmz2.pub
- `040_dmz2-authorized-keys-de-websync-con-from-10.10.30.11.png` · dmz2: authorized_keys de websync con from="10.10.30.11"
- `041_dmz2-permisos-700-600-y-huella-de-la-llave-correcta.png` · dmz2: permisos 700/600 y huella de la llave correcta
- `042_dmz1-ssh-con-la-llave-a-websync-10.10.30.12-responde-dmz2.png` · dmz1: ssh con la llave a websync@10.10.30.12 responde dmz2
- `043_dmz1-rsync-del-portal-a-dmz2-y-cron-etc-cron.d-sync-portal-cada-minuto.png` · dmz1: rsync del portal a dmz2 y cron /etc/cron.d/sync-portal cada minuto
- `044_dmz2-archivos-del-portal-recibidos.png` · dmz2: archivos del portal recibidos

**F_haproxy-keepalived**

- `045_dmz1-portal.pem-crt-key-ca-en-etc-haproxy-certs-640-root-haproxy.png` · dmz1: portal.pem (crt + key + CA) en /etc/haproxy/certs, 640 root:haproxy
- `046_dmz2-portal.pem-igual.png` · dmz2: portal.pem igual
- `047_dmz1-haproxy.cfg-https-en-10.10.30.100-443-tls-1.2-hsts-80-redirige-ba.png` · dmz1 haproxy.cfg: HTTPS en 10.10.30.100:443 (TLS 1.2+, HSTS), 80 redirige, backend dmz1/dmz2:8080 con chequeo /salud.html
- `048_dmz2-haproxy.cfg-mismo-contenido.png` · dmz2 haproxy.cfg: mismo contenido
- `049_dmz1-haproxy-c-falla-en-la-linea-51-srv-name-no-existe-en-haproxy-2.0.png` · dmz1: haproxy -c falla en la línea 51 (%[srv_name] no existe en HAProxy 2.0) y avisa de DH 1024
- `050_dmz2-el-mismo-error-de-haproxy.cfg.png` · dmz2: el mismo error de haproxy.cfg
- `051_dmz1-editar-etc-keepalived-keepalived.conf.png` · dmz1: editar /etc/keepalived/keepalived.conf
- `052_dmz1-keepalived-master-prioridad-150-vrid-51-en-vlan30-chequeo-pgrep-h.png` · dmz1 keepalived: MASTER, prioridad 150, VRID 51 en vlan30, chequeo pgrep haproxy, unicast
- `053_dmz2-editar-keepalived.conf.png` · dmz2: editar keepalived.conf
- `054_dmz2-keepalived-backup-prioridad-100-unicast-desde-10.10.30.12.png` · dmz2 keepalived: BACKUP, prioridad 100, unicast desde 10.10.30.12
- `055_dmz1-netplan-con-la-vlan-renombrada-a-vlan30-10.10.30.11-y-reboot.png` · dmz1: netplan con la VLAN renombrada a vlan30 (10.10.30.11) y reboot
- `056_dmz2-netplan-con-vlan30-10.10.30.12-y-reboot.png` · dmz2: netplan con vlan30 (10.10.30.12) y reboot

**G_prueba-failover**

- `057_dmz1-tiene-la-vip-10.10.30.100-y-es-master.png` · dmz1 tiene la VIP 10.10.30.100 y es MASTER
- `058_dmz2-queda-en-backup.png` · dmz2 queda en BACKUP
- `059_prueba-detener-haproxy-en-dmz1.png` · Prueba: detener haproxy en dmz1
- `060_la-vip-pasa-a-dmz2.png` · La VIP pasa a dmz2
- `061_arrancar-haproxy-en-dmz1-la-vip-vuelve-a-dmz1.png` · Arrancar haproxy en dmz1: la VIP vuelve a dmz1
- `062_dmz2-suelta-la-vip.png` · dmz2 suelta la VIP

**H_correo**

- `063_dmz1-mail.crt-y-mail.key-en-etc-ssl-llave-640-root-ssl-cert.png` · dmz1: mail.crt y mail.key en /etc/ssl (llave 640 root:ssl-cert)
- `064_dmz2-mail.crt-y-mail.key-igual.png` · dmz2: mail.crt y mail.key igual
- `065_dmz1-debconf-internet-site-mail1.tempest.lab-e-instalar-postfix-doveco.png` · dmz1: debconf (Internet Site, mail1.tempest.lab) e instalar postfix, dovecot, opendkim, opendmarc y policyd-spf
- `066_dmz1-existe-etc-postfix-main.cf.png` · dmz1: existe /etc/postfix/main.cf
- `067_dmz1-buzones-farid-edgar-johnny-y-soporte-creados-con-adduser.png` · dmz1: buzones farid, edgar, johnny y soporte creados con adduser
- `068_dmz1-postconf-e-de-tls-sasl-milters-falla-bash-sslv2-event-not-found-e.png` · dmz1: postconf -e de TLS/SASL/milters FALLA: "-bash: !SSLv2,: event not found" (el ! dentro de comillas dobles)
- `069_dmz1-editar-etc-postfix-master.cf.png` · dmz1: editar /etc/postfix/master.cf
- `070_dmz1-master.cf-submission-587-y-smtps-465-con-tls-y-sasl-servicio-poli.png` · dmz1 master.cf: submission (587) y smtps (465) con TLS y SASL; servicio policyd-spf
- `071_dmz1-dovecot-maildir-ssl-required-con-mail.crt-tls-1.2-sin-texto-plano.png` · dmz1 Dovecot: Maildir, ssl required con mail.crt, TLS 1.2+, sin texto plano, socket auth para Postfix
- `072_dmz1-dkim-llave-s2026-de-2048-bits-y-registro-txt-s2026.-domainkey.png` · dmz1 DKIM: llave s2026 de 2048 bits y registro TXT s2026._domainkey
- `073_dmz1-editar-etc-opendkim.conf.png` · dmz1: editar /etc/opendkim.conf
- `074_dmz1-opendkim.conf-dominio-tempest.lab-selector-s2026-modo-sv-internal.png` · dmz1 opendkim.conf: dominio tempest.lab, selector s2026, modo sv, InternalHosts
- `075_dmz1-editar-etc-default-opendkim.png` · dmz1: editar /etc/default/opendkim
- `076_dmz1-etc-default-opendkim-socket-inet-8891-localhost-guardado.png` · dmz1 /etc/default/opendkim: SOCKET=inet:8891@localhost (guardado)
- `077_dmz1-opendkim-reiniciado-y-escuchando-en-127.0.0.1-8891.png` · dmz1: opendkim reiniciado y escuchando en 127.0.0.1:8891
- `078_dmz1-opendmarc.conf-authservid-mail1.tempest.lab-socket-inet-8893-loca.png` · dmz1 opendmarc.conf: AuthservID mail1.tempest.lab, socket inet:8893@localhost
- `079_dmz1-editar-etc-default-opendmarc.png` · dmz1: editar /etc/default/opendmarc
- `080_dmz1-etc-default-opendmarc-socket-inet-8893-localhost-guardado.png` · dmz1 /etc/default/opendmarc: SOCKET inet:8893@localhost (guardado)
- `081_dmz1-reiniciar-y-habilitar-opendkim-opendmarc-postfix-y-dovecot-ufw-25.png` · dmz1: reiniciar y habilitar opendkim, opendmarc, postfix y dovecot; ufw 25 y 465/587/993 desde 10.10.0.0/16

**I_correo-MX2**

- `082_dmz2-debconf-mail2.tempest.lab-e-instalar-postfix-y-opendkim.png` · dmz2: debconf mail2.tempest.lab e instalar postfix y opendkim
- `083_dmz2-existe-etc-postfix-main.cf.png` · dmz2: existe /etc/postfix/main.cf
- `084_host-scp-de-la-llave-dkim-s2026.private-de-dmz1-a-dmz2-y-borrado-local.png` · Host: scp de la llave DKIM s2026.private de dmz1 a dmz2 y borrado local
- `085_dmz1-copia-temporal-de-la-llave-y-borrado.png` · dmz1: copia temporal de la llave y borrado
- `086_dmz2-llave-dkim-en-etc-opendkim-keys-tempest.lab-600-opendkim.png` · dmz2: llave DKIM en /etc/opendkim/keys/tempest.lab (600 opendkim)
- `087_dmz2-postconf-mail2-como-relay-de-respaldo-hacia-mail1.tempest.lab-25.png` · dmz2 postconf: mail2 como relay de respaldo hacia [mail1.tempest.lab]:25 (transport)
- `088_dmz2-editar-etc-opendkim.conf.png` · dmz2: editar /etc/opendkim.conf
- `089_dmz2-opendkim.conf-mismo-dominio-y-selector-s2026.png` · dmz2 opendkim.conf: mismo dominio y selector s2026
- `090_dmz2-editar-etc-default-opendkim.png` · dmz2: editar /etc/default/opendkim
- `091_dmz2-etc-default-opendkim-socket-inet-8891-localhost.png` · dmz2 /etc/default/opendkim: SOCKET=inet:8891@localhost
- `092_dmz2-opendkim-escuchando-en-127.0.0.1-8891.png` · dmz2: opendkim escuchando en 127.0.0.1:8891
- `093_dmz2-postfix-reiniciado-y-activo.png` · dmz2: postfix reiniciado y activo
- `094_dmz2-habilitar-opendkim-y-postfix-ufw-25-tcp.png` · dmz2: habilitar opendkim y postfix; ufw 25/tcp
- `095_dmz2-opendkim-y-postfix-activos-transport-a-mail1-y-conexion-a-mail1-2.png` · dmz2: opendkim y postfix activos, transport a mail1 y conexión a mail1:25 correcta

**J_DNS-correo**

- `096_dmz1-registro-dkim-s2026.-domainkey-para-publicar.png` · dmz1: registro DKIM s2026._domainkey para publicar
- `097_dmz1-opendkim-usa-el-dns-10.10.30.1-sin-trustanchor-opendkim-testkey-k.png` · dmz1: opendkim usa el DNS 10.10.30.1 sin TrustAnchor; opendkim-testkey: key OK
- `098_dmz2-lo-mismo-opendkim-testkey-key-ok.png` · dmz2: lo mismo; opendkim-testkey: key OK

**K_prueba-correo**

- `099_dmz2-enviar-correo-de-prueba-de-soporte-a-farid-tempest.lab.png` · dmz2: enviar correo de prueba de soporte@ a farid@tempest.lab
- `100_buzon-de-farid-en-dmz1-spf-pass-y-firma-dkim-s2026-dmarc-none.png` · Buzón de farid en dmz1: SPF Pass y firma DKIM s2026; dmarc=none
