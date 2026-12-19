# 09-cliente

Parte E: VM Cliente (Debian 13 Xfce) y pruebas de usuario.

| Archivo | Qué muestra | Fecha |
| --- | --- | --- |
| `01-vbox-cliente-general.png` | VirtualBox: configuración general | 10/12/2026 22:42 |
| `02-vbox-cliente-red.png` | VirtualBox: red para la instalación | 10/12/2026 22:42 |
| `03-virtualbox-maquinas.png` | Máquinas del laboratorio en VirtualBox | 10/12/2026 22:44 |
| `04-debian-instalador.png` | Instalador de Debian 13 | 10/12/2026 22:44 |
| `05-idioma.png` | Idioma | 10/12/2026 22:45 |
| `06-ubicacion.png` | Ubicación | 10/12/2026 22:45 |
| `07-teclado.png` | Teclado | 10/12/2026 22:46 |
| `08-nombre-maquina.png` | Nombre de la máquina | 10/12/2026 22:49 |
| `09-dominio.png` | Dominio tempest.lab | 10/12/2026 22:50 |
| `10-clave-root.png` | Contraseña de root (oculta) | 10/12/2026 22:50 |
| `11-usuario-nombre.png` | Nombre del usuario | 10/12/2026 22:50 |
| `12-usuario.png` | Usuario | 10/12/2026 22:50 |
| `13-usuario-clave.png` | Contraseña del usuario (oculta) | 10/12/2026 22:51 |
| `14-particionado-1.png` | Particionado | 10/12/2026 22:52 |
| `15-particionado-2.png` | Particionado | 10/12/2026 22:52 |
| `16-particionado-3.png` | Particionado | 10/12/2026 22:52 |
| `17-particionado-confirmar.png` | Confirmación del particionado | 10/12/2026 22:52 |
| `18-gestor-paquetes.png` | Gestor de paquetes | 10/12/2026 22:55 |
| `19-replica-pais.png` | Réplica de Debian: país | 10/12/2026 22:55 |
| `20-replica-servidor.png` | Réplica de Debian: servidor | 10/12/2026 22:55 |
| `21-popularity-contest.png` | Estadísticas de uso | 10/12/2026 22:58 |
| `22-seleccion-programas.png` | Selección de programas: Xfce | 10/12/2026 23:00 |
| `23-grub.png` | GRUB | 10/12/2026 23:09 |
| `24-grub-disco.png` | GRUB: disco | 10/12/2026 23:10 |
| `25-instalacion-completada.png` | Instalación completada | 10/12/2026 23:11 |
| `26-escritorio.png` | Escritorio del Cliente | 10/12/2026 23:12 |
| `27-guest-additions.png` | Guest Additions de VirtualBox | 10/12/2026 23:16 |
| `28-apt-paquetes.png` | Instalación de paquetes | 10/12/2026 23:21 |
| `29-build-essential.png` | Dependencias de Guest Additions | 10/12/2026 23:22 |
| `30-vbox-cliente-trunk.png` | VirtualBox: adaptador en la red trunk | 10/12/2026 23:25 |
| `31-nmcli-vlan10.png` | Conexión VLAN 10 con nmcli | 10/12/2026 23:31 |
| `32-ip-vlan10.png` | IP por DHCP en la VLAN 10 | 10/12/2026 23:32 |
| `33-ip-vlan10-dns.png` | IP, ruta y DNS | 10/12/2026 23:33 |
| `34-ip-a.png` | Interfaces del Cliente | 10/12/2026 23:33 |
| `35-pfsense-dashboard.png` | Panel de pfSense-1 | 10/12/2026 23:34 |
| `36-pfsense-dhcp-leases.png` | Arrendamiento DHCP del Cliente | 10/12/2026 23:35 |
| `37-descarga-ca.png` | Descarga de la CA de Tempest | 10/12/2026 23:36 |
| `38-firefox.png` | Firefox | 10/12/2026 23:38 |
| `39-firefox-ajustes.png` | Firefox: ajustes | 10/12/2026 23:40 |
| `40-firefox-certificados.png` | Firefox: administrador de certificados | 10/12/2026 23:41 |
| `41-firefox-importar-ca.png` | Firefox: importar la CA | 10/12/2026 23:42 |
| `42-firefox-ca-confianza.png` | Firefox: CA de confianza | 10/12/2026 23:42 |
| `43-portal-https.png` | Portal con candado en el Cliente | 10/12/2026 23:43 |
| `44-thunderbird-imap.png` | Thunderbird: servidor IMAP mail1 | 10/12/2026 23:47 |
| `45-thunderbird-smtp.png` | Thunderbird: servidor SMTP con STARTTLS | 10/12/2026 23:48 |
| `46-thunderbird.png` | Thunderbird | 10/12/2026 23:49 |
| `47-thunderbird-ajustes.png` | Thunderbird: ajustes | 10/12/2026 23:50 |
| `48-thunderbird-certificados.png` | Thunderbird: certificados | 10/12/2026 23:50 |
| `49-thunderbird-servidor-salida.png` | Thunderbird: servidor de salida | 10/12/2026 23:51 |
| `50-thunderbird-clave.png` | Thunderbird: contraseña (oculta) | 10/12/2026 23:51 |
| `51-thunderbird-bandeja.png` | Bandeja de entrada de farid | 10/12/2026 23:52 |
| `52-thunderbird-bandeja-2.png` | Bandeja de entrada | 10/12/2026 23:54 |
| `53-thunderbird-enviados.png` | Correos enviados | 10/12/2026 23:57 |
| `54-dmz1-buzon-edgar.png` | El correo en el buzón de edgar en DMZ-1 | 10/12/2026 23:59 |
| `55-thunar-red-smb.png` | Carpeta compartida de TrueNAS en Thunar | 11/12/2026 00:01 |
| `56-truenas-shell.png` | TrueNAS: shell | 11/12/2026 00:03 |
| `57-truenas-shell-2.png` | TrueNAS: shell | 11/12/2026 00:03 |
| `58-thunar-carpeta-compartida.png` | Carpeta compartida abierta | 11/12/2026 00:04 |
| `59-terminal-smb.png` | Acceso SMB desde la terminal | 11/12/2026 00:06 |
