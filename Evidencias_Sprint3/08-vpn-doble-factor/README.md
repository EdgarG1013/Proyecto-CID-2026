# 08-vpn-doble-factor

Parte D.7: FreeRADIUS con TOTP y OpenVPN (HU-20).

| Archivo | Qué muestra | Fecha |
| --- | --- | --- |
| `01-freeradius-instalar.png` | Instalación de FreeRADIUS y Google Authenticator | 10/12/2026 21:10 |
| `02-freeradius-pam.png` | FreeRADIUS valida con PAM | 10/12/2026 21:14 |
| `03-pam-radiusd.png` | PAM: código TOTP y contraseña | 10/12/2026 21:15 |
| `04-usuario-vpn-johnny.png` | Usuario de VPN johnny | 10/12/2026 21:21 |
| `05-usuario-vpn-edgar.png` | Usuario de VPN edgar | 10/12/2026 21:22 |
| `06-usuario-vpn-johnny-2.png` | Usuario de VPN johnny (continuación) | 10/12/2026 21:23 |
| `07-pfsense-dashboard.png` | Panel de pfSense-1 | 10/12/2026 21:29 |
| `08-pfsense-servidores-autenticacion.png` | Servidores de autenticación | 10/12/2026 21:29 |
| `09-pfsense-servidor-radius.png` | Servidor RADIUS en GESTIÓN | 10/12/2026 21:31 |
| `10-pfsense-servidores-lista.png` | RADIUS agregado | 10/12/2026 21:32 |
| `11-pfsense-prueba-autenticacion.png` | Prueba de autenticación RADIUS | 10/12/2026 21:33 |
| `12-pfsense-prueba-ok.png` | Autenticación correcta con contraseña y código | 10/12/2026 21:34 |
| `13-openvpn-servidores.png` | OpenVPN: servidores | 10/12/2026 21:34 |
| `14-wizard-tipo-autenticacion.png` | Asistente: autenticación por RADIUS | 10/12/2026 21:35 |
| `15-wizard-paso-2.png` | Asistente: servidor RADIUS | 10/12/2026 21:35 |
| `16-wizard-paso-3.png` | Asistente: selección de servidor | 10/12/2026 21:35 |
| `17-wizard-ca.png` | Asistente: CA de Tempest | 10/12/2026 21:36 |
| `18-wizard-certificado-servidor.png` | Asistente: certificado del servidor VPN | 10/12/2026 21:38 |
| `19-wizard-configuracion-general.png` | Asistente: UDP 1194 en la WAN | 10/12/2026 21:44 |
| `20-wizard-cifrado-tunel.png` | Asistente: cifrado y red del túnel | 10/12/2026 21:44 |
| `21-wizard-cliente.png` | Asistente: ajustes para el cliente | 10/12/2026 21:44 |
| `22-wizard-reglas.png` | Asistente: reglas de firewall | 10/12/2026 21:45 |
| `23-wizard-finalizado.png` | Asistente finalizado | 10/12/2026 21:45 |
| `24-openvpn-servidor-creado.png` | Servidor OpenVPN creado | 10/12/2026 21:45 |
| `25-openvpn-servidor-edicion.png` | Edición del servidor OpenVPN | 10/12/2026 21:46 |
| `26-openvpn-servidores-2.png` | Servidores OpenVPN | 10/12/2026 21:47 |
| `27-openvpn-servidores-3.png` | Servidores OpenVPN | 10/12/2026 21:48 |
| `28-reglas-openvpn.png` | Reglas de la interfaz OpenVPN | 10/12/2026 21:48 |
| `29-regla-wan-1194.png` | Regla de la WAN para UDP 1194 | 10/12/2026 21:49 |
| `30-reglas-firewall.png` | Reglas del firewall | 10/12/2026 21:50 |
| `31-paquete-client-export.png` | Paquete de exportación de clientes | 10/12/2026 21:51 |
| `32-client-export-instalando.png` | Instalación del exportador | 10/12/2026 22:00 |
| `33-client-export-instalado.png` | Exportador instalado | 10/12/2026 22:00 |
| `34-client-export.png` | Exportación del perfil del cliente | 10/12/2026 22:03 |
| `35-client-export-opciones.png` | Opciones del perfil exportado | 10/12/2026 22:04 |
| `36-edge-dnat-1194.png` | Edge: DNAT de UDP 1194 a la VIP | 10/12/2026 22:14 |
| `37-edge-dnat-1194-guardar.png` | Edge: regla guardada | 10/12/2026 22:15 |
| `38-windows-scp-ovpn.png` | Perfil .ovpn copiado a la Externa | 10/12/2026 22:19 |
| `39-regla-wan-aplicada.png` | Regla de la WAN aplicada | 10/12/2026 22:19 |
| `40-regla-wan-destino-vip.png` | Regla de la WAN con destino la VIP 192.168.100.4 | 10/12/2026 22:20 |
| `41-externa-openvpn-conexion.png` | Externa: conexión VPN con doble factor | 10/12/2026 22:30 |
| `42-externa-acceso-gestion.png` | Externa: acceso a gestión por el túnel | 10/12/2026 22:31 |
| `43-reglas-wan-final.png` | Reglas de la WAN finales | 10/12/2026 22:33 |
| `44-logs-openvpn.png` | Registros de OpenVPN | 10/12/2026 22:33 |
| `45-logs-openvpn-detalle.png` | Registros de OpenVPN: usuario autenticado | 10/12/2026 22:33 |
