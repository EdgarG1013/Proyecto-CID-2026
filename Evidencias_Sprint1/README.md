# Evidencias Sprint 1 · Perímetro (Edge, admin-vlan40, pfSense-1 y pfSense-2)

Capturas de la construcción del perímetro en el PC-A, del 24/11/2026 al 26/11/2026, ordenadas por máquina y por paso de la guía. Son 255 capturas; ninguna se eliminó ni se recortó. Tres acercamientos con contraseñas escritas a mano se dejaron fuera del repositorio (ver al final).

## Cómo está organizado

- Una carpeta por máquina, en el orden en que se construyen: `00` a `05`.
- Dentro de cada máquina, una subcarpeta por fase con la letra del paso de la guía (A, B, C...).
- Los archivos se numeran de forma continua dentro de cada máquina (`001`, `002`...), en el orden lógico de los pasos.
- Si la captura corresponde a una captura pedida en la guía, el nombre termina con su código, por ejemplo `__PF1-17`.
- En `05_pfSense-1_parte-B`, las capturas tomadas en el nodo respaldo empiezan por `pfSense-2_` y están en el punto de la guía donde se verifica la sincronización.
- `indice_evidencias.csv` relaciona cada archivo nuevo con su nombre original (`Captura de pantalla AAAA-MM-DD HHMMSS.png`) para rastrear la hora exacta.

## Cambios de orden respecto a la hora de captura

| Capturas | Se tomaron | Quedaron en | Motivo |
| --- | --- | --- | --- |
| Regla SYNC de pfSense-1 (5 capturas) | Después de instalar pfSense-2 por consola | `03_pfSense-1_parte-A/E` | Es el último paso de la parte A de pfSense-1 |
| Incidente del túnel y Red NAT admin-vlan (9 capturas) | Intercaladas con el asistente de pfSense-1 | `02_admin-vlan40/E` | Son cambios de la VM admin-vlan40, no de pfSense |
| Ping y login de pfSense por el túnel (3 capturas) | Después de la consola de pfSense-1 | `02_admin-vlan40/D` | Prueban el funcionamiento de la VM admin-vlan40 |
| Asistente de pfSense-1 (pasos antes y después del incidente) | En dos tandas | `03_pfSense-1_parte-A/D` seguidas | Es un solo asistente |
| Verificaciones en pfSense-2 (8 capturas) | Durante la parte B | `05_pfSense-1_parte-B`, junto al paso que verifican | La guía las pide en ese punto |

Las correcciones hechas sobre la marcha se dejaron junto a su paso para que se vean el error y su arreglo: espejo de Alpine con 404 (Edge B), NAT saliente con `WAN address` (H), Domain Name con una IP (I) y reglas DNS/bloqueo en TCP (J).

## 00_VirtualBox · VirtualBox: red NAT inet-lab (3 capturas)

### A_red-NAT-inet-lab

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `001_virtualbox-herramientas-red.png` |  | VirtualBox: Herramientas > Red |
| `002_administrador-de-red-pestana-redes-nat-crear.png` |  | Administrador de red: pestaña Redes NAT > Crear |
| `003_red-nat-inet-lab-10.0.2.0-24-sin-dhcp.png` |  | Red NAT inet-lab 10.0.2.0/24 sin DHCP |

## 01_Edge · Edge (Alpine): router NAT del Internet simulado (33 capturas)

### A_crear-VM

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `001_vm-edge-general-y-memoria-512-mb.png` |  | VM Edge: General y memoria 512 MB |
| `002_adaptador-1-red-nat-inet-lab.png` |  | Adaptador 1 Red NAT inet-lab |
| `003_adaptador-2-red-interna-transito.png` |  | Adaptador 2 Red interna transito |

### B_instalar-Alpine

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `004_primer-arranque-kernel-panic-io-apic.png` |  | Primer arranque: kernel panic (IO-APIC) |
| `005_arranque-correcto-de-alpine-3.24-login.png` |  | Arranque correcto de Alpine 3.24 (login) |
| `006_setup-alpine-teclado-latam-y-hostname-edge.png` |  | setup-alpine: teclado latam y hostname edge |
| `007_setup-alpine-eth0-10.0.2.10-24-y-eth1-192.168.100.1-29.png` |  | setup-alpine: eth0 10.0.2.10/24 y eth1 192.168.100.1/29 |
| `008_setup-alpine-zona-horaria-proxy-ntp-y-espejo-f.png` |  | setup-alpine: zona horaria, proxy, NTP y espejo (f) |
| `009_espejos-con-404-y-creacion-del-usuario-edgar.png` |  | Espejos con 404 y creación del usuario edgar |
| `010_error-de-instalacion-syslinux-espejo-sin-3.24.png` |  | Error de instalación: syslinux (espejo sin 3.24) |
| `011_correccion-repositorio-dl-cdn-y-setup-disk__EDGE-05.png` | EDGE-05 | Corrección: repositorio dl-cdn y setup-disk (EDGE-05) |
| `012_quitar-la-iso-del-lector-optico.png` |  | Quitar la ISO del lector óptico |
| `013_arranque-desde-el-disco__EDGE-06.png` | EDGE-06 | Arranque desde el disco (EDGE-06) |

### C_paquetes-y-red

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `014_virtualbox-red-reenvio-temporal-para-ssh.png` |  | VirtualBox > Red (reenvío temporal para SSH) |
| `015_red-nat-inet-lab-regla-de-reenvio-temporal-2223.png` |  | Red NAT inet-lab: regla de reenvío temporal 2223 |
| `016_ssh-temporal-desde-windows-puerto-2223.png` |  | SSH temporal desde Windows (puerto 2223) |
| `017_apk-update-apk-upgrade.png` |  | apk update && apk upgrade |
| `018_su-root.png` |  | su - (root) |
| `019_apk-add-iptables-iproute2-tcpdump-curl-nano-bind-tools.png` |  | apk add iptables iproute2 tcpdump curl nano bind-tools |
| `020_ping-a-10.0.2.1-y-1.1.1.1__EDGE-07.png` | EDGE-07 | Ping a 10.0.2.1 y 1.1.1.1 (EDGE-07) |
| `021_nano-etc-network-interfaces.png` |  | nano /etc/network/interfaces |
| `022_interfaces-con-la-ip-10.0.2.11-de-mx2.png` |  | interfaces con la IP 10.0.2.11 de MX2 |
| `023_networking-restart-e-ip-br-a__EDGE-08.png` | EDGE-08 | networking restart e ip -br a (EDGE-08) |

### D_router-NAT-y-cortafuegos

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `024_ip-forward-1__EDGE-09.png` | EDGE-09 | ip_forward = 1 (EDGE-09) |
| `025_nano-root-edge-fw.sh.png` |  | nano /root/edge-fw.sh |
| `026_script-edge-fw.sh.png` |  | Script edge-fw.sh |
| `027_aplicar-guardar-y-cargar-al-arranque-iptables-l__EDGE-10.png` | EDGE-10 | Aplicar, guardar y cargar al arranque; iptables -L (EDGE-10) |
| `028_tabla-nat-masquerade-y-dnat__EDGE-11.png` | EDGE-11 | Tabla nat: MASQUERADE y DNAT (EDGE-11) |
| `029_reboot.png` |  | reboot |
| `030_ssh-por-el-reenvio-ya-no-entra-cortafuegos-activo.png` |  | SSH por el reenvío ya no entra (cortafuegos activo) |
| `031_retiro-de-la-regla-de-reenvio-temporal-en-inet-lab.png` |  | Retiro de la regla de reenvío temporal en inet-lab |
| `032_arranque-carga-iptables-ip-br-a.png` |  | Arranque: carga iptables; ip -br a |
| `033_tras-reinicio-ip-forward-y-nat-siguen__EDGE-12.png` | EDGE-12 | Tras reinicio: ip_forward y NAT siguen (EDGE-12) |

## 02_admin-vlan40 · admin-vlan40 (Alpine): bastión de administración en la VLAN 40 (24 capturas)

### A_crear-VM

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `001_vm-admin-vlan40-general-y-memoria-512-mb.png` |  | VM admin-vlan40: General y memoria 512 MB |
| `002_adaptador-1-red-interna-trunk-promiscuo__ADM-02.png` | ADM-02 | Adaptador 1 Red interna trunk, promiscuo (ADM-02) |
| `003_adaptador-2-nat-reenvio-de-puertos.png` |  | Adaptador 2 NAT > Reenvío de puertos |
| `004_regla-de-reenvio-127.0.0.1-2222-22.png` |  | Regla de reenvío 127.0.0.1:2222 > 22 |

### B_instalar-Alpine

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `005_setup-alpine-hostname-eth0-none-root.png` |  | setup-alpine: hostname, eth0 none, root |
| `006_setup-alpine-ntp-espejo-dl-cdn-1-y-usuario-johnny.png` |  | setup-alpine: NTP, espejo dl-cdn (1) y usuario johnny |
| `007_login-de-johnny-tras-instalar.png` |  | Login de johnny tras instalar |

### C_configurar-VLAN-40-y-SSH

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `008_apk-update-upgrade-y-apk-add-iproute2-curl-nano.png` |  | apk update/upgrade y apk add iproute2 curl nano |
| `009_allowtcpforwarding-yes-y-reinicio-de-sshd.png` |  | AllowTcpForwarding yes y reinicio de sshd |
| `010_interfaces-vlan-40-eth0.40-y-eth1.png` |  | interfaces: VLAN 40 (eth0.40) y eth1 |
| `011_nano-etc-network-interfaces.png` |  | nano /etc/network/interfaces |
| `012_networking-restart-eth0.40-10.10.40.50-24.png` |  | networking restart: eth0.40 10.10.40.50/24 |

### D_primer-uso-del-tunel

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `013_ping-a-pfsense-1-por-la-vlan-40.png` |  | Ping a pfSense-1 por la VLAN 40 |
| `014_navegador-por-el-tunel-aviso-de-certificado.png` |  | Navegador por el túnel: aviso de certificado |
| `015_login-de-pfsense-1-por-el-tunel__ADM-06.png` | ADM-06 | Login de pfSense-1 por el túnel (ADM-06) |

### E_incidente-NAT-y-solucion

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `016_incidente-sshd-t-sin-llaves-como-usuario.png` |  | Incidente: sshd -t sin llaves (como usuario) |
| `017_incidente-eth1-cambiada-a-dhcp.png` |  | Incidente: eth1 cambiada a dhcp |
| `018_primer-intento-red-nat-admin-vlan-10.0.9.0-24.png` |  | Primer intento: Red NAT admin-vlan 10.0.9.0/24 |
| `019_solucion-red-nat-admin-vlan-10.0.2.0-24__ADM-01.png` | ADM-01 | Solución: Red NAT admin-vlan 10.0.2.0/24 (ADM-01) |
| `020_solucion-reenvio-127.0.0.1-2222-10.0.2.15-22.png` |  | Solución: reenvío 127.0.0.1:2222 > 10.0.2.15:22 |
| `021_solucion-adaptador-2-en-red-nat-admin-vlan__ADM-03.png` | ADM-03 | Solución: adaptador 2 en Red NAT admin-vlan (ADM-03) |
| `022_interfaces-eth1-dhcp-con-direccion-intermedio.png` |  | interfaces: eth1 (dhcp con dirección, intermedio) |
| `023_interfaces-eth1-fija-10.0.2.15-24-gw-10.0.2.1.png` |  | interfaces: eth1 fija 10.0.2.15/24 gw 10.0.2.1 |
| `024_ip-a-eth1-10.0.2.15-y-eth0.40-10.10.40.50__ADM-04.png` | ADM-04 | ip a: eth1 10.0.2.15 y eth0.40 10.10.40.50 (ADM-04) |

## 03_pfSense-1_parte-A · pfSense-1, parte A: instalación y configuración base (71 capturas)

### A_crear-VM

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `001_vm-pfsense-1-general-bsd-freebsd-64-bit-y-memoria__PF1-01-02.png` | PF1-01/02 | VM pfSense-1: General (BSD, FreeBSD 64-bit) y memoria (PF1-01/02) |
| `002_adaptador-1-transito__PF1-03.png` | PF1-03 | Adaptador 1 transito (PF1-03) |
| `003_adaptador-2-pfsync__PF1-04.png` | PF1-04 | Adaptador 2 pfsync (PF1-04) |
| `004_adaptador-3-trunk__PF1-05.png` | PF1-05 | Adaptador 3 trunk (PF1-05) |
| `005_adaptador-4-srv20__PF1-06.png` | PF1-06 | Adaptador 4 srv20 (PF1-06) |

### B_instalar-pfSense

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `006_instalador-copyright.png` |  | Instalador: copyright |
| `007_instalador-install__PF1-07.png` | PF1-07 | Instalador: Install (PF1-07) |
| `008_particionado-auto-zfs.png` |  | Particionado Auto (ZFS) |
| `009_configuracion-zfs__PF1-08.png` | PF1-08 | Configuración ZFS (PF1-08) |
| `010_tipo-stripe.png` |  | Tipo stripe |
| `011_disco-ada0.png` |  | Disco ada0 |
| `012_confirmacion-de-borrado-del-disco.png` |  | Confirmación de borrado del disco |
| `013_instalacion-completa__PF1-09.png` | PF1-09 | Instalación completa (PF1-09) |
| `014_apagado-desde-la-shell.png` |  | Apagado desde la shell |
| `015_quitar-la-iso-del-lector-optico.png` |  | Quitar la ISO del lector óptico |

### C_consola-VLAN-e-IP

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `016_primer-arranque-asignacion-automatica-wan-em0-lan-em1.png` |  | Primer arranque: asignación automática (WAN em0, LAN em1) |
| `017_opcion-1-crear-vlan-10-sobre-em2.png` |  | Opción 1: crear VLAN 10 sobre em2 |
| `018_vlan-40-y-50-sobre-em2.png` |  | VLAN 40 y 50 sobre em2 |
| `019_lista-de-las-4-vlan__PF1-10.png` | PF1-10 | Lista de las 4 VLAN (PF1-10) |
| `020_asignacion-wan-lan-y-opt1-a-opt5.png` |  | Asignación WAN, LAN y OPT1 a OPT5 |
| `021_resumen-de-asignacion__PF1-11.png` | PF1-11 | Resumen de asignación (PF1-11) |
| `022_menu-de-consola-con-la-nueva-asignacion.png` |  | Menú de consola con la nueva asignación |
| `023_opcion-2-elegir-interfaz.png` |  | Opción 2: elegir interfaz |
| `024_wan-192.168.100.2-29.png` |  | WAN 192.168.100.2/29 |
| `025_wan-gateway-192.168.100.1-por-defecto.png` |  | WAN: gateway 192.168.100.1 por defecto |
| `026_wan-configurada-en-192.168.100.2-29.png` |  | WAN configurada en 192.168.100.2/29 |
| `027_opcion-2-lan.png` |  | Opción 2 > LAN |
| `028_lan-10.10.40.2-24.png` |  | LAN 10.10.40.2/24 |
| `029_lan-configurada-sin-dhcp-https.png` |  | LAN configurada (sin DHCP, HTTPS) |
| `030_menu-de-consola-con-wan-y-lan__PF1-12.png` | PF1-12 | Menú de consola con WAN y LAN (PF1-12) |
| `031_ping-a-192.168.100.1__PF1-13.png` | PF1-13 | Ping a 192.168.100.1 (PF1-13) |
| `032_ping-a-1.1.1.1__PF1-13.png` | PF1-13 | Ping a 1.1.1.1 (PF1-13) |

### D_asistente-y-usuario-admin

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `033_asistente-bienvenida.png` |  | Asistente: bienvenida |
| `034_asistente-paso-1-de-9.png` |  | Asistente: paso 1 de 9 |
| `035_general-information-valores-iniciales.png` |  | General Information (valores iniciales) |
| `036_general-information-pfsense-1-tempest.lab__PF1-14.png` | PF1-14 | General Information: pfSense-1 / tempest.lab (PF1-14) |
| `037_time-server-america-bogota.png` |  | Time Server America/Bogota |
| `038_wan-con-rfc1918-desmarcado__PF1-15.png` | PF1-15 | WAN con RFC1918 desmarcado (PF1-15) |
| `039_lan-10.10.40.2-24.png` |  | LAN 10.10.40.2/24 |
| `040_contrasena-de-admin-oculta.png` |  | Contraseña de admin (oculta) |
| `041_reload-configuration.png` |  | Reload configuration |
| `042_asistente-completado-paso-9-de-9.png` |  | Asistente completado (paso 9 de 9) |
| `043_dashboard-aviso-de-copyright-accept.png` |  | Dashboard: aviso de copyright (Accept) |
| `044_dashboard-de-pfsense-1-2.7.2-admin-10.10.40.50__PF1-16.png` | PF1-16 | Dashboard de pfSense-1 (2.7.2, admin@10.10.40.50) (PF1-16) |
| `045_menu-system-user-manager.png` |  | Menú System > User Manager |
| `046_crear-usuario-administrador-tempest-grupo-admins.png` |  | Crear usuario administrador Tempest (grupo admins) |
| `047_lista-de-usuarios-tempest-y-admin.png` |  | Lista de usuarios: Tempest y admin |
| `048_login-con-el-usuario-tempest.png` |  | Login con el usuario Tempest |
| `049_dashboard-como-tempest.png` |  | Dashboard como Tempest |

### E_interfaces-ajustes-y-regla-SYNC

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `050_menu-interfaces-assignments.png` |  | Menú Interfaces > Assignments |
| `051_assignments-opt1-seleccionada.png` |  | Assignments: OPT1 seleccionada |
| `052_opt1-sync-172.16.0.1-30__PF1-18.png` | PF1-18 | OPT1 > SYNC 172.16.0.1/30 (PF1-18) |
| `053_assignments-opt2-seleccionada.png` |  | Assignments: OPT2 seleccionada |
| `054_opt2-usuarios-10.10.10.2-24.png` |  | OPT2 > USUARIOS 10.10.10.2/24 |
| `055_opt3-dmz-10.10.30.2-24.png` |  | OPT3 > DMZ 10.10.30.2/24 |
| `056_opt4-invitados-10.10.50.2-24.png` |  | OPT4 > INVITADOS 10.10.50.2/24 |
| `057_opt5-servidores-10.10.20.2-24.png` |  | OPT5 > SERVIDORES 10.10.20.2/24 |
| `058_lan-gestion.png` |  | LAN > GESTION |
| `059_assignments-final-con-los-7-nombres__PF1-17.png` | PF1-17 | Assignments final con los 7 nombres (PF1-17) |
| `060_menu-system-advanced.png` |  | Menú System > Advanced |
| `061_advanced-pestana-networking.png` |  | Advanced: pestaña Networking |
| `062_disable-hardware-checksum-offload__PF1-19.png` | PF1-19 | Disable hardware checksum offload (PF1-19) |
| `063_aviso-de-reinicio-por-el-cambio-de-checksum.png` |  | Aviso de reinicio por el cambio de checksum |
| `064_dashboard-tras-reinicio-status-interfaces.png` |  | Dashboard tras reinicio > Status > Interfaces |
| `065_status-interfaces-wan-gestion-sync.png` |  | Status Interfaces: WAN, GESTION, SYNC |
| `066_status-interfaces-usuarios-dmz-invitados-servidores__PF1-21.png` | PF1-21 | Status Interfaces: USUARIOS, DMZ, INVITADOS, SERVIDORES (PF1-21) |
| `067_menu-firewall-rules.png` |  | Menú Firewall > Rules |
| `068_rules-sync-vacia-add.png` |  | Rules SYNC vacía > Add |
| `069_regla-sync-accion-interfaz-y-origen.png` |  | Regla SYNC: acción, interfaz y origen |
| `070_regla-sync-descripcion.png` |  | Regla SYNC: descripción |
| `071_regla-sync-creada__PF1-20.png` | PF1-20 | Regla SYNC creada (PF1-20) |

## 04_pfSense-2 · pfSense-2: instalacion, configuración base y pfsync (64 capturas)

### A_crear-VM

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `001_vm-general-bsd-freebsd-64-bit-y-memoria__PF2-01-02.png` | PF2-01/02 | VM: General (BSD, FreeBSD 64-bit) y memoria (PF2-01/02) |
| `002_adaptador-1-transito__PF2-03.png` | PF2-03 | Adaptador 1 transito (PF2-03) |
| `003_adaptador-2-pfsync__PF2-04.png` | PF2-04 | Adaptador 2 pfsync (PF2-04) |
| `004_adaptador-3-trunk__PF2-05.png` | PF2-05 | Adaptador 3 trunk (PF2-05) |
| `005_adaptador-4-srv20__PF2-06.png` | PF2-06 | Adaptador 4 srv20 (PF2-06) |

### B_instalar-pfSense

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `006_instalador-copyright.png` |  | Instalador: copyright |
| `007_instalador-install.png` |  | Instalador: Install |
| `008_particionado-auto-zfs.png` |  | Particionado Auto (ZFS) |
| `009_configuracion-zfs__PF2-07.png` | PF2-07 | Configuración ZFS (PF2-07) |
| `010_tipo-stripe.png` |  | Tipo stripe |
| `011_disco-ada0.png` |  | Disco ada0 |
| `012_confirmacion-de-borrado-del-disco.png` |  | Confirmación de borrado del disco |
| `013_instalacion-completa__PF2-08.png` | PF2-08 | Instalación completa (PF2-08) |
| `014_apagado-desde-la-shell.png` |  | Apagado desde la shell |
| `015_quitar-la-iso-del-lector-optico.png` |  | Quitar la ISO del lector óptico |

### C_consola-VLAN-e-IP

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `016_consola-crear-vlan-y.png` |  | Consola: crear VLAN (y) |
| `017_vlan-40-y-50-sobre-em2.png` |  | VLAN 40 y 50 sobre em2 |
| `018_lista-de-vlan-y-asignacion-wan-lan__PF2-09.png` | PF2-09 | Lista de VLAN y asignación WAN/LAN (PF2-09) |
| `019_asignacion-opt1-a-opt5.png` |  | Asignación OPT1 a OPT5 |
| `020_resumen-de-asignacion__PF2-10.png` | PF2-10 | Resumen de asignación (PF2-10) |
| `021_menu-de-consola-opcion-2.png` |  | Menú de consola, opción 2 |
| `022_wan-192.168.100.3-29.png` |  | WAN 192.168.100.3/29 |
| `023_wan-gateway-192.168.100.1-configurado.png` |  | WAN gateway 192.168.100.1 configurado |
| `024_opcion-2-lan.png` |  | Opción 2 > LAN |
| `025_lan-10.10.40.3-24.png` |  | LAN 10.10.40.3/24 |
| `026_menu-de-consola-con-wan-y-lan__PF2-11.png` | PF2-11 | Menú de consola con WAN y LAN (PF2-11) |
| `027_ping-a-192.168.100.1__PF2-12.png` | PF2-12 | Ping a 192.168.100.1 (PF2-12) |
| `028_pantalla-de-transicion-de-la-consola.png` |  | Pantalla de transición de la consola |
| `029_ping-a-1.1.1.1__PF2-12.png` | PF2-12 | Ping a 1.1.1.1 (PF2-12) |

### D_asistente

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `030_login-de-pfsense-2-puerto-9443.png` |  | Login de pfSense-2 (puerto 9443) |
| `031_asistente-bienvenida.png` |  | Asistente: bienvenida |
| `032_general-information-pfsense-2-tempest.lab__PF2-13.png` | PF2-13 | General Information pfSense-2 / tempest.lab (PF2-13) |
| `033_time-server-america-bogota.png` |  | Time Server America/Bogota |
| `034_wan-con-rfc1918-desmarcado__PF2-14.png` | PF2-14 | WAN con RFC1918 desmarcado (PF2-14) |
| `035_lan-10.10.40.3-24.png` |  | LAN 10.10.40.3/24 |
| `036_asistente-completado.png` |  | Asistente completado |
| `037_dashboard-aviso-de-copyright.png` |  | Dashboard: aviso de copyright |

### E_interfaces-ajustes-regla-SYNC-y-pfsync

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `038_dashboard-interfaces-assignments__PF2-15.png` | PF2-15 | Dashboard > Interfaces > Assignments (PF2-15) |
| `039_assignments-opt1-seleccionada.png` |  | Assignments: OPT1 seleccionada |
| `040_opt1-sync-172.16.0.2-30.png` |  | OPT1 > SYNC 172.16.0.2/30 |
| `041_assignments-opt2-seleccionada.png` |  | Assignments: OPT2 seleccionada |
| `042_opt2-usuarios-10.10.10.3-24.png` |  | OPT2 > USUARIOS 10.10.10.3/24 |
| `043_opt3-dmz-10.10.30.3-24-editando.png` |  | OPT3 > DMZ 10.10.30.3/24 (editando) |
| `044_assignments-opt3-seleccionada.png` |  | Assignments: OPT3 seleccionada |
| `045_opt3-dmz-10.10.30.3-24.png` |  | OPT3 > DMZ 10.10.30.3/24 |
| `046_assignments-opt4-seleccionada.png` |  | Assignments: OPT4 seleccionada |
| `047_opt4-invitados-10.10.50.3-24.png` |  | OPT4 > INVITADOS 10.10.50.3/24 |
| `048_assignments-opt5-seleccionada.png` |  | Assignments: OPT5 seleccionada |
| `049_opt5-servidores-10.10.20.3-24.png` |  | OPT5 > SERVIDORES 10.10.20.3/24 |
| `050_assignments-lan-seleccionada.png` |  | Assignments: LAN seleccionada |
| `051_lan-gestion-10.10.40.3-24.png` |  | LAN > GESTION 10.10.40.3/24 |
| `052_assignments-final__PF2-16.png` | PF2-16 | Assignments final (PF2-16) |
| `053_menu-system-advanced.png` |  | Menú System > Advanced |
| `054_advanced-networking.png` |  | Advanced > Networking |
| `055_disable-hardware-checksum-offload__PF2-17.png` | PF2-17 | Disable hardware checksum offload (PF2-17) |
| `056_reinicio.png` |  | Reinicio |
| `057_dashboard-firewall-rules.png` |  | Dashboard > Firewall > Rules |
| `058_rules-pestana-wan-add.png` |  | Rules: pestaña WAN > Add |
| `059_regla-sync-en-pfsense-2__PF2-18.png` | PF2-18 | Regla SYNC en pfSense-2 (PF2-18) |
| `060_lista-de-reglas-tras-guardar-la-regla-sync.png` |  | Lista de reglas tras guardar la regla SYNC |
| `061_menu-system-high-availability.png` |  | Menú System > High Availability |
| `062_high-avail.-sync-pfsync-lleno-xmlrpc-vacio__PF2-19.png` | PF2-19 | High Avail. Sync: pfsync lleno, XMLRPC vacío (PF2-19) |
| `063_menu-diagnostics-ping.png` |  | Menú Diagnostics > Ping |
| `064_ping-por-sync-a-172.16.0.1__PF2-20.png` | PF2-20 | Ping por SYNC a 172.16.0.1 (PF2-20) |

## 05_pfSense-1_parte-B · pfSense-1, parte B: alta disponibilidad, NAT, DHCP, reglas y respaldos (60 capturas)

### F_sincronizacion-HA

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `001_menu-system-high-availability.png` |  | Menú System > High Availability |
| `002_high-avail.-sync-pfsync-xmlrpc__PF1-22.png` | PF1-22 | High Avail. Sync: pfsync + XMLRPC (PF1-22) |
| `003_high-avail.-sync-guardado-firewall-rules.png` |  | High Avail. Sync guardado > Firewall > Rules |
| `004_pfSense-2_regla-sync-sincronizada-en-pfsense-2__PF2-21.png` | PF2-21 | Regla SYNC sincronizada en pfSense-2 (PF2-21) |

### G_IP-virtuales-CARP

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `005_menu-firewall-virtual-ips.png` |  | Menú Firewall > Virtual IPs |
| `006_vip-carp-wan-192.168.100.4-vhid-1__PF1-23.png` | PF1-23 | VIP CARP WAN 192.168.100.4 VHID 1 (PF1-23) |
| `007_vip-carp-wan-192.168.100.5-vhid-2.png` |  | VIP CARP WAN 192.168.100.5 VHID 2 |
| `008_vip-carp-usuarios-10.10.10.1-vhid-10.png` |  | VIP CARP USUARIOS 10.10.10.1 VHID 10 |
| `009_vip-carp-servidores-10.10.20.1-vhid-20.png` |  | VIP CARP SERVIDORES 10.10.20.1 VHID 20 |
| `010_vip-carp-dmz-10.10.30.1-vhid-30.png` |  | VIP CARP DMZ 10.10.30.1 VHID 30 |
| `011_vip-carp-gestion-10.10.40.1-vhid-40.png` |  | VIP CARP GESTION 10.10.40.1 VHID 40 |
| `012_vip-carp-invitados-10.10.50.1-vhid-50.png` |  | VIP CARP INVITADOS 10.10.50.1 VHID 50 |
| `013_lista-de-las-7-vip__PF1-24.png` | PF1-24 | Lista de las 7 VIP (PF1-24) |
| `014_status-carp-todo-master__PF1-25.png` | PF1-25 | Status CARP: todo MASTER (PF1-25) |
| `015_pfSense-2_status-carp-todo-backup__PF2-22.png` | PF2-22 | Status CARP: todo BACKUP (PF2-22) |

### H_NAT-saliente

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `016_menu-firewall-nat.png` |  | Menú Firewall > NAT |
| `017_nat-saliente-formulario-inicial.png` |  | NAT saliente: formulario inicial |
| `018_nat-saliente-corregido-ipv4-y-vip-192.168.100.4.png` |  | NAT saliente corregido: IPv4 y VIP 192.168.100.4 |
| `019_outbound-nat-hibrido-con-la-regla__PF1-26.png` | PF1-26 | Outbound NAT híbrido con la regla (PF1-26) |

### I_DHCP-failover

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `020_cambios-aplicados-services-dhcp-server.png` |  | Cambios aplicados > Services > DHCP Server |
| `021_dhcp-usuarios-opciones-generales.png` |  | DHCP USUARIOS: opciones generales |
| `022_dhcp-usuarios-otras-opciones-domain-name-con-ip.png` |  | DHCP USUARIOS: otras opciones (Domain Name con IP) |
| `023_dhcp-usuarios-habilitado-y-rango__PF1-27.png` | PF1-27 | DHCP USUARIOS: habilitado y rango (PF1-27) |
| `024_dhcp-usuarios-corregido-tempest.lab-y-failover-10.10.10.3.png` |  | DHCP USUARIOS corregido: tempest.lab y failover 10.10.10.3 |
| `025_dhcp-invitados-habilitado-y-rango__PF1-28.png` | PF1-28 | DHCP INVITADOS: habilitado y rango (PF1-28) |
| `026_dhcp-invitados-gateway-dominio-y-failover-10.10.50.3.png` |  | DHCP INVITADOS: gateway, dominio y failover 10.10.50.3 |

### J_alias-y-reglas

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `027_cambios-aplicados-firewall-aliases.png` |  | Cambios aplicados > Firewall > Aliases |
| `028_alias-red-privada.png` |  | Alias RED_PRIVADA |
| `029_alias-puertos-web.png` |  | Alias PUERTOS_WEB |
| `030_lista-de-alias__PF1-29.png` | PF1-29 | Lista de alias (PF1-29) |
| `031_menu-firewall-rules.png` |  | Menú Firewall > Rules |
| `032_usuarios-regla-1-dns.png` |  | USUARIOS regla 1: DNS |
| `033_usuarios-regla-2-ping-al-gateway.png` |  | USUARIOS regla 2: ping al gateway |
| `034_usuarios-regla-3-web-solo-hacia-internet.png` |  | USUARIOS regla 3: web solo hacia Internet |
| `035_usuarios-regla-3-con-error-de-alias-de-puertos.png` |  | USUARIOS regla 3 con error de alias de puertos |
| `036_usuarios-regla-4-bloqueo-con-registro.png` |  | USUARIOS regla 4: bloqueo con registro |
| `037_reglas-usuarios-primera-version.png` |  | Reglas USUARIOS: primera versión |
| `038_reglas-usuarios-dns-corregido-a-tcp-udp.png` |  | Reglas USUARIOS: DNS corregido a TCP/UDP |
| `039_reglas-usuarios-finales__PF1-31.png` | PF1-31 | Reglas USUARIOS finales (PF1-31) |
| `040_usuarios-seleccionar-y-copy.png` |  | USUARIOS: seleccionar y Copy |
| `041_copiar-reglas-a-invitados.png` |  | Copiar reglas a INVITADOS |
| `042_reglas-invitados.png` |  | Reglas INVITADOS |
| `043_copiar-reglas-a-servidores.png` |  | Copiar reglas a SERVIDORES |
| `044_servidores-regla-ntp.png` |  | SERVIDORES: regla NTP |
| `045_reglas-servidores-con-ntp.png` |  | Reglas SERVIDORES con NTP |
| `046_reglas-servidores-finales__PF1-32.png` | PF1-32 | Reglas SERVIDORES finales (PF1-32) |
| `047_copiar-reglas-a-dmz.png` |  | Copiar reglas a DMZ |
| `048_reglas-dmz__PF1-33.png` | PF1-33 | Reglas DMZ (PF1-33) |
| `049_gestion-borrar-regla-ipv6.png` |  | GESTION: borrar regla IPv6 |
| `050_reglas-gestion-finales__PF1-30.png` | PF1-30 | Reglas GESTION finales (PF1-30) |
| `051_menu-status-system-logs.png` |  | Menú Status > System Logs |
| `052_log-firewall-default-blocks.png` |  | Log firewall default blocks |
| `053_pfSense-2_reglas-usuarios-sincronizadas__PF2-23.png` | PF2-23 | Reglas USUARIOS sincronizadas (PF2-23) |
| `054_pfSense-2_reglas-dmz-sincronizadas.png` |  | Reglas DMZ sincronizadas |
| `055_pfSense-2_reglas-invitados-sincronizadas.png` |  | Reglas INVITADOS sincronizadas |
| `056_pfSense-2_reglas-servidores-sincronizadas.png` |  | Reglas SERVIDORES sincronizadas |
| `057_pfSense-2_dhcp-usuarios-sincronizado__PF2-24.png` | PF2-24 | DHCP USUARIOS sincronizado (PF2-24) |

### K_respaldos-cifrados

| Archivo | Código guía | Qué muestra |
| --- | --- | --- |
| `058_menu-diagnostics-backup-restore.png` |  | Menú Diagnostics > Backup & Restore |
| `059_respaldo-cifrado-de-pfsense-1__PF1-34.png` | PF1-34 | Respaldo cifrado de pfSense-1 (PF1-34) |
| `060_pfSense-2_respaldo-cifrado-de-pfsense-2__PF2-25.png` | PF2-25 | Respaldo cifrado de pfSense-2 (PF2-25) |

## Capturas retiradas (no subir)

Están en la carpeta `NO_SUBIR_capturas_con_datos_sensibles`, fuera de `Evidencias_Sprint1`. Cada una es un acercamiento de otra captura que sí está en el repositorio, así que no se pierde ningún paso. Si esas contraseñas se usan de verdad en el laboratorio, conviene cambiarlas.

| Original | Dato escrito a mano | Captura equivalente en el repositorio |
| --- | --- | --- |
| `Captura de pantalla 2026-11-26 113408.png` | Contraseña de admin de pfSense-1 | `03_pfSense-1_parte-A/D_asistente-y-usuario-admin/040_contrasena-de-admin-oculta.png` |
| `Captura de pantalla 2026-11-26 163332.png` | Contraseña de las VIP CARP | `05_pfSense-1_parte-B/G_IP-virtuales-CARP/006_vip-carp-wan-192.168.100.4-vhid-1__PF1-23.png` |
| `Captura de pantalla 2026-11-26 182552.png` | Contraseña del respaldo cifrado | `05_pfSense-1_parte-B/K_respaldos-cifrados/059_respaldo-cifrado-de-pfsense-1__PF1-34.png` |
