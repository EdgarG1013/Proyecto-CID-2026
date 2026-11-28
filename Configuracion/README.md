# Configuracion · Respaldos de pfSense

Respaldos de la configuración completa de los dos cortafuegos del perímetro, exportados al cierre del Sprint 1 (26/11/2026). Versionarlos aquí deja trazabilidad de cada cambio en el firewall (requerimiento 3.3 de integridad).

| Archivo | Nodo | Rol CARP | Fecha |
| :-- | :-- | :-: | :-: |
| `config-pfSense-1.tempest.lab-20261126182616.xml` | pfSense-1 | MASTER | 26/11/2026 18:26 |
| `config-pfSense-2.tempest.lab-20261126182645.xml` | pfSense-2 | BACKUP | 26/11/2026 18:26 |

## Qué incluyen

Toda la configuración de pfSense CE 2.7.2 al terminar el Sprint 1:

- Interfaces y VLAN (WAN, SYNC, USUARIOS, SERVIDORES, DMZ, GESTION, INVITADOS).
- Alta disponibilidad: pfsync, sincronización XMLRPC y las 7 IP virtuales CARP.
- NAT saliente híbrido hacia la VIP `192.168.100.4`.
- DHCP con failover en USUARIOS e INVITADOS.
- Alias (`RED_PRIVADA`, `PUERTOS_WEB`) y reglas por interfaz con denegación por defecto.
- Usuarios y ajustes del sistema.

## Cifrado

Los archivos están **cifrados** con la opción *Encrypt this configuration file* de pfSense (AES), por eso su contenido empieza con `---- BEGIN config.xml ----` seguido de texto en Base64 y no se puede leer directamente. Así el repositorio no expone contraseñas, hashes ni llaves del cortafuegos.

La contraseña de cifrado **no está en el repositorio**: se comparte entre los integrantes por un canal aparte.

## Cómo restaurar

1. Entrar al panel del nodo desde la VLAN de gestión (por el túnel SSH del bastión `admin-vlan40`).
2. Ir a **Diagnostics > Backup & Restore**, sección *Restore Backup*.
3. Elegir *Restore area: All*, seleccionar el archivo `.xml` del nodo y marcar **Configuration file is encrypted**.
4. Escribir la contraseña de cifrado y pulsar **Restore Configuration**. El nodo se reinicia.

Restaurar cada archivo solo en su nodo: pfSense-2 recibe parte de su configuración por XMLRPC desde pfSense-1, y sus IP propias son distintas.

## Cómo generar un respaldo nuevo

1. **Diagnostics > Backup & Restore > Backup Configuration**, área *All*.
2. Marcar **Encrypt this configuration file** y usar la contraseña del equipo.
3. Descargar y subir el archivo a esta carpeta sin cambiarle el nombre (pfSense ya incluye el nodo, el dominio y la fecha).
4. Hacer el commit con un mensaje que diga qué cambió, por ejemplo `config(pfSense): reglas de la DMZ para el portal`.

Las capturas del proceso están en [`Evidencias_Sprint1/05_pfSense-1_parte-B/K_respaldos-cifrados`](../Evidencias_Sprint1/05_pfSense-1_parte-B/K_respaldos-cifrados/) (PF1-34 y PF2-25).
