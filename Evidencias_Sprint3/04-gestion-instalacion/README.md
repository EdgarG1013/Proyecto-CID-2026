# 04-gestion-instalacion

Parte D.1 a D.3: instalación y endurecimiento de GESTIÓN, certificado y acceso desde Windows.

| Archivo | Qué muestra | Fecha |
| --- | --- | --- |
| `01-vbox-gestion-general.png` | VirtualBox: configuración general de GESTIÓN | 10/12/2026 15:48 |
| `02-vbox-gestion-red.png` | VirtualBox: adaptador en la red trunk | 10/12/2026 15:48 |
| `03-ubuntu-red-1.png` | Instalador: interfaces de red | 10/12/2026 15:57 |
| `04-ubuntu-red-2.png` | Instalador: interfaces de red | 10/12/2026 15:57 |
| `05-ubuntu-red-3.png` | Instalador: interfaces de red | 10/12/2026 15:57 |
| `06-ubuntu-vlan-40.png` | Instalador: creación de la VLAN 40 | 10/12/2026 15:57 |
| `07-ubuntu-red-vlan40.png` | Instalador: VLAN 40 creada | 10/12/2026 15:57 |
| `08-ubuntu-ip-vlan40.png` | Instalador: IP fija 10.10.40.10 | 10/12/2026 16:19 |
| `09-ubuntu-disco.png` | Instalador: disco con LVM | 10/12/2026 16:19 |
| `10-ubuntu-usuario.png` | Instalador: usuario sysadmin | 10/12/2026 16:20 |
| `11-ubuntu-openssh.png` | Instalador: servidor OpenSSH | 10/12/2026 16:20 |
| `12-ssh-primer-acceso.png` | Primer acceso por SSH a través del bastión | 10/12/2026 16:24 |
| `13-apt-full-upgrade.png` | Actualización del sistema | 10/12/2026 16:25 |
| `14-paquetes-base.png` | chrony, fail2ban, ufw y utilidades | 10/12/2026 16:38 |
| `15-quitar-snapd.png` | Eliminación de snapd | 10/12/2026 16:39 |
| `16-zona-horaria.png` | Zona horaria America/Bogota | 10/12/2026 16:39 |
| `17-lvextend.png` | Ampliación del volumen lógico | 10/12/2026 16:40 |
| `18-chrony-pfsense.png` | NTP apuntando a pfSense | 10/12/2026 16:40 |
| `19-sshd-endurecimiento.png` | Configuración endurecida de SSH | 10/12/2026 16:40 |
| `20-ufw-reglas.png` | Firewall local ufw | 10/12/2026 16:41 |
| `21-sysctl-endurecimiento.png` | Parámetros sysctl de red | 10/12/2026 16:41 |
| `22-sysctl-aplicar.png` | Aplicación de sysctl | 10/12/2026 16:42 |
| `23-netplan-vlan40.png` | Netplan con la VLAN 40 | 10/12/2026 16:51 |
| `24-comprobacion-red-servicios.png` | IP, servicios activos y NTP | 10/12/2026 16:55 |
| `25-ufw-estado.png` | Estado de ufw | 10/12/2026 16:55 |
| `26-hostname-ip-ruta-disco.png` | Nombre, IP, ruta y disco | 10/12/2026 16:55 |
| `27-windows-scp-certificados.png` | Copia de la CA y del certificado de GESTIÓN | 10/12/2026 16:56 |
| `28-ca-confianza.png` | CA de Tempest agregada a las de confianza | 10/12/2026 16:58 |
| `29-certificado-gestion-instalado.png` | Certificado y llave de GESTIÓN instalados | 10/12/2026 16:59 |
| `30-windows-hosts-abrir.png` | Archivo hosts de Windows | 10/12/2026 17:00 |
| `31-ssh-config-localforward.png` | Config SSH con LocalForward 8445 a GESTIÓN | 10/12/2026 17:00 |
| `32-ssh-carpeta.png` | Carpeta .ssh de Windows | 10/12/2026 17:01 |
| `33-windows-hosts-gestion.png` | hosts de Windows con gestion.tempest.lab | 10/12/2026 17:02 |
