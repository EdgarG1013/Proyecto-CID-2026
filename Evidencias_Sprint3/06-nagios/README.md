# 06-nagios

Parte D.5: monitoreo con Nagios y NRPE (HU-23).

| Archivo | Qué muestra | Fecha |
| --- | --- | --- |
| `01-postfix-satelite.png` | Postfix satélite en GESTIÓN para las alertas | 10/12/2026 17:43 |
| `02-postfix-relay.png` | Relay hacia mail1 y respaldo mail2 | 10/12/2026 17:45 |
| `03-correo-prueba-alertas.png` | Correo de prueba enviado | 10/12/2026 17:45 |
| `04-dmz1-buzon-soporte.png` | El correo de prueba en el buzón de soporte | 10/12/2026 17:46 |
| `05-apache-modulos.png` | Módulos de Apache para la web de Nagios | 10/12/2026 17:46 |
| `06-htdigest-usuario.png` | Usuario nagiosadmin con autenticación Digest | 10/12/2026 17:46 |
| `07-apache-nagios-cgi.png` | Configuración web de Nagios | 10/12/2026 17:47 |
| `08-cgi-autenticacion.png` | Autenticación activa en cgi.cfg | 10/12/2026 17:47 |
| `09-apache-https.png` | HTTPS con el certificado de GESTIÓN | 10/12/2026 17:48 |
| `10-tempest-cfg-comandos.png` | tempest.cfg: comandos | 10/12/2026 17:51 |
| `11-tempest-cfg-hosts.png` | tempest.cfg: hosts | 10/12/2026 17:51 |
| `12-tempest-cfg-servicios.png` | tempest.cfg: servicios | 10/12/2026 17:52 |
| `13-tempest-cfg-servicios-2.png` | tempest.cfg: servicios (continuación) | 10/12/2026 17:52 |
| `14-srv1-nrpe-instalar.png` | SRV-1: instalación de NRPE | 10/12/2026 17:56 |
| `15-srv1-nrpe-allowed-hosts.png` | SRV-1: NRPE solo acepta a GESTIÓN | 10/12/2026 17:58 |
| `16-srv1-nrpe-check-mem.png` | SRV-1: plugin check_mem y comandos NRPE | 10/12/2026 17:58 |
| `17-srv2-nrpe-instalar.png` | SRV-2: instalación de NRPE | 10/12/2026 17:59 |
| `18-srv2-nrpe-allowed-hosts.png` | SRV-2: NRPE solo acepta a GESTIÓN | 10/12/2026 18:04 |
| `19-srv2-nrpe-check-mem.png` | SRV-2: plugin check_mem y comandos NRPE | 10/12/2026 18:05 |
| `20-dmz1-nrpe-instalar.png` | DMZ-1: instalación de NRPE | 10/12/2026 18:05 |
| `21-dmz1-nrpe-allowed-hosts.png` | DMZ-1: NRPE solo acepta a GESTIÓN | 10/12/2026 18:07 |
| `22-dmz1-nrpe-check-mem.png` | DMZ-1: plugin check_mem y comandos NRPE | 10/12/2026 18:07 |
| `23-dmz2-nrpe-instalar.png` | DMZ-2: instalación de NRPE | 10/12/2026 18:08 |
| `24-dmz2-nrpe-allowed-hosts.png` | DMZ-2: NRPE solo acepta a GESTIÓN | 10/12/2026 18:08 |
| `25-dmz2-nrpe-check-mem.png` | DMZ-2: plugin check_mem y comandos NRPE | 10/12/2026 18:09 |
| `26-gestion-check-nrpe.png` | GESTIÓN consulta NRPE de cada servidor | 10/12/2026 18:10 |
| `27-nagios-verificar-config.png` | Verificación de la configuración de Nagios | 10/12/2026 18:10 |
| `28-nagios-reiniciar.png` | Reinicio de Nagios | 10/12/2026 18:11 |
| `29-web-login.png` | Inicio de sesión en la web de Nagios por HTTPS | 10/12/2026 18:13 |
| `30-dmz1-ufw-8080.png` | DMZ-1: puerto 8080 abierto solo a GESTIÓN | 10/12/2026 18:41 |
| `31-dmz2-ufw-8080.png` | DMZ-2: puerto 8080 abierto solo a GESTIÓN | 10/12/2026 18:41 |
| `32-respaldo-tempest-cfg.png` | Respaldo de tempest.cfg antes de ampliar los servicios | 10/12/2026 18:44 |
| `33-servicios-adicionales.png` | Servicios adicionales: VIP del portal, MySQL, IMAPS, envío y SMB | 10/12/2026 18:44 |
| `34-nombre-servicio-corregido.png` | Corrección del nombre del servicio y verificación | 10/12/2026 18:46 |
| `35-nagios-reiniciar-2.png` | Reinicio de Nagios con todos los servicios | 10/12/2026 18:47 |
| `36-dmz2-disco-llenado.png` | Prueba de umbral: disco de DMZ-2 casi lleno | 10/12/2026 18:48 |
| `37-dmz1-alerta-recibida.png` | Correo de alerta de Nagios en el buzón de soporte | 10/12/2026 18:50 |
| `38-dmz2-disco-umbral.png` | Prueba de umbral: resultado en DMZ-2 | 10/12/2026 18:51 |
