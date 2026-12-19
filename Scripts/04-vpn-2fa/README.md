# 04 · VPN con doble factor

| Archivo | Uso |
| --- | --- |
| `freeradius/configurar-freeradius.sh` | En GESTIÓN, con sudo: instala FreeRADIUS y Google Authenticator y activa PAM |
| `freeradius/pam.d-radiusd` | `/etc/pam.d/radiusd`: primero el código TOTP, luego la contraseña |
| `freeradius/clients.conf.fragmento` | Al final de `/etc/freeradius/3.0/clients.conf`, con el secreto real en lugar de `CAMBIAR_SECRETO_RADIUS` |
| `freeradius/alta-usuario-vpn.sh` | Crea un usuario de VPN y su TOTP: `sudo ./alta-usuario-vpn.sh <usuario>` |
| `edge/iptables-vpn.sh` | En el Edge: publica UDP 1194 hacia la VIP WAN 192.168.100.4 |

El servidor OpenVPN, el servidor RADIUS y la exportación de clientes se configuran en la web de pfSense (ver capturas de `evidencias-sprint3/08-vpn-doble-factor`).
