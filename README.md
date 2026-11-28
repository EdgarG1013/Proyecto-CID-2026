<div align="center">

# Proyecto CID 2026

### Red corporativa descentralizada

Implementación y administración de una red corporativa con enfoque en la tríada CID (confidencialidad, integridad y disponibilidad)

<br>

[![Jira](https://img.shields.io/badge/Tablero-Jira-D88938?style=for-the-badge&logo=jira&logoColor=white)][jira]
[![Documentos Scrum](https://img.shields.io/badge/Documentos-Scrum-0F8ED4?style=for-the-badge&logo=googledrive&logoColor=white)][drive-scrum]
[![Presentaciones](https://img.shields.io/badge/Presentaciones-Drive-07294E?style=for-the-badge&logo=googledrive&logoColor=white)][drive-presentaciones]

![pfSense](https://img.shields.io/badge/pfSense_CE-2.7.2-07294E?style=flat-square&logo=pfsense&logoColor=white)
![Alpine Linux](https://img.shields.io/badge/Alpine_Linux-3.24-07294E?style=flat-square&logo=alpinelinux&logoColor=white)
![VirtualBox](https://img.shields.io/badge/VirtualBox-7-07294E?style=flat-square&logo=virtualbox&logoColor=white)
![iptables](https://img.shields.io/badge/iptables-NAT-07294E?style=flat-square&logo=linux&logoColor=white)
![Scrum](https://img.shields.io/badge/Metodolog%C3%ADa-Scrum-07294E?style=flat-square&logo=scrumalliance&logoColor=white)

</div>

---

## Descripción

Proyecto del curso de **Ciberseguridad** de la Universidad del Valle, Sede Pacífico. Se diseña e implementa, en un laboratorio virtualizado, la red de una empresa agroindustrial con sede principal en Buenaventura, sedes en Cali y Guapi, 120 usuarios y tres procesos críticos: facturación, correo corporativo y portal de clientes.

Cada control se configura y se demuestra con evidencia asociada a un pilar de la tríada, tomando como referencia ISO/IEC 27001:2022, NIST CSF 2.0 y CIS Controls v8. El dominio del laboratorio es `tempest.lab`.

Este repositorio contiene:

- **Configuración:** respaldos cifrados de los dos cortafuegos pfSense.
- **Scripts:** automatización usada en el laboratorio, como el cortafuegos del router Edge.
- **Evidencias por sprint:** capturas de cada paso de la implementación, ordenadas por máquina y con su código de la guía.
- **Llaves:** solo material público (llaves SSH `.pub` y certificados); nunca llaves privadas.

## Estructura del repositorio

| Carpeta | Contenido |
| :-- | :-- |
| [`Configuracion/`](Configuracion/) | Respaldos cifrados de `pfSense-1` y `pfSense-2` |
| [`Scripts/`](Scripts/) | Scripts de automatización (`edge-fw.sh`) |
| [`Keys/`](Keys/) | Llaves públicas y certificados del laboratorio |
| [`Evidencias_Sprint1/`](Evidencias_Sprint1/) | Perímetro: Edge, admin-vlan40, pfSense-1 y pfSense-2 (255 capturas) |
| [`Evidencias_Sprint2/`](Evidencias_Sprint2/) | Servidores internos y DMZ |
| [`Evidencias_Sprint3/`](Evidencias_Sprint3/) | Gestión, monitoreo, pruebas finales y sustentación |

## Avance por sprint

| Sprint | Entrega | Alcance | Estado |
| :-: | :-: | :-- | :-: |
| 1 | 28/11/2026 | Repositorio, infraestructura base, Edge, bastión de gestión y pfSense en alta disponibilidad (CARP, pfsync, VLAN, NAT, DHCP failover, reglas y respaldos) | ✅ Terminado |
| 2 | 05/12/2026 | Servidores internos (VLAN SERVIDORES) y servicios publicados en la DMZ | 🔄 En curso |
| 3 | 12/12/2026 | Gestión, monitoreo, pruebas de la tríada, informe y sustentación | ⏳ Pendiente |

## Topología y direccionamiento

```mermaid
flowchart LR
    INET["Internet simulado<br/>inet-lab 10.0.2.0/24"] --- EDGE["Edge (Alpine)<br/>NAT + iptables"]
    EDGE ---|"Tránsito 192.168.100.0/29<br/>VIP .4 / .5"| PF1["pfSense-1<br/>MASTER"]
    EDGE --- PF2["pfSense-2<br/>BACKUP"]
    PF1 <-->|"SYNC 172.16.0.0/30<br/>pfsync + XMLRPC"| PF2
    PF1 --- ZONAS["USUARIOS · SERVIDORES · DMZ<br/>GESTIÓN · INVITADOS"]
    PF2 --- ZONAS
```

| Segmento | Red | Gateway (VIP CARP) | pfSense-1 / pfSense-2 | Uso |
| :-- | :-- | :-: | :-: | :-- |
| inet-lab | `10.0.2.0/24` | `10.0.2.1` | — | Internet simulado (red NAT de VirtualBox) |
| Tránsito (WAN) | `192.168.100.0/29` | Edge `.1` | `.2` / `.3` | Enlace Edge–pfSense; VIP `.4` (VHID 1) y `.5` (VHID 2) |
| SYNC | `172.16.0.0/30` | — | `.1` / `.2` | pfsync y XMLRPC entre los dos nodos |
| VLAN 10 · USUARIOS | `10.10.10.0/24` | `.1` (VHID 10) | `.2` / `.3` | Equipos de usuarios, DHCP failover |
| SERVIDORES | `10.10.20.0/24` | `.1` (VHID 20) | `.2` / `.3` | Servidores internos (interfaz dedicada `srv20`) |
| VLAN 30 · DMZ | `10.10.30.0/24` | `.1` (VHID 30) | `.2` / `.3` | Servicios publicados |
| VLAN 40 · GESTIÓN | `10.10.40.0/24` | `.1` (VHID 40) | `.2` / `.3` | Administración; bastión `admin-vlan40` en `.50` |
| VLAN 50 · INVITADOS | `10.10.50.0/24` | `.1` (VHID 50) | `.2` / `.3` | Red de invitados, DHCP failover |

La política es de **denegación por defecto**: cada zona solo tiene los flujos justificados en la matriz de reglas, y los paneles de administración solo responden desde la VLAN de gestión.

## Gestión del proyecto

El proyecto se desarrolla con **Scrum** en tres sprints semanales: las épicas, historias de usuario y tareas se gestionan en Jira, y los documentos de gestión (actas, cronograma, matrices de riesgos y de amenazas/vulnerabilidades) se guardan en Drive.

| Recurso | Enlace |
| :-- | :-- |
| Tablero de gestión | [Jira · proyecto PC2][jira] |
| Documentos Scrum | [Carpeta Scrum en Drive][drive-scrum] |
| Presentaciones | [Carpeta Presentaciones en Drive][drive-presentaciones] |
| Repositorio | [github.com/EdgarG1013/Proyecto-CID-2026](https://github.com/EdgarG1013/Proyecto-CID-2026) |

## Integrantes

| Integrante | Código | Rol Scrum | Pilar CID | Frente técnico |
| :-- | :-: | :-- | :-- | :-- |
| Johnny Stanley Ortiz Mondragón | 2366403 | Scrum Master | Confidencialidad | Perímetro: Edge y cortafuegos pfSense |
| Farid Sebastián España Rodríguez | 2366299 | Product Owner | Integridad | Servidores internos |
| Edgar Stiven García Aragón | 2366309 | Equipo técnico | Disponibilidad | DMZ, gestión, monitoreo y pruebas |

---

## Tecnologías

| Tecnología | Uso |
| :-- | :-- |
| VirtualBox | Virtualización del laboratorio, redes NAT e internas |
| pfSense CE 2.7.2 | Cortafuegos en alta disponibilidad (CARP + pfsync), VLAN, NAT, DHCP failover |
| Alpine Linux 3.24 | Router Edge del Internet simulado y bastión de gestión |
| iptables | NAT, publicación de servicios y cortafuegos del Edge |
| Git y GitHub | Versionamiento de configuraciones, scripts y evidencias |
| Jira | Backlog, sprints y seguimiento |

## Manejo de información sensible

- Los respaldos de pfSense se suben **cifrados**; la contraseña se comparte entre los integrantes por fuera del repositorio.
- No se suben contraseñas, llaves privadas ni tokens. Las capturas con datos escritos a mano se retiraron (ver el final de [`Evidencias_Sprint1/README.md`](Evidencias_Sprint1/README.md)).
- En [`Keys/`](Keys/) solo va material público.

---

<div align="center">
<sub>Universidad del Valle · Sede Pacífico · Ciberseguridad · Proyecto CID © 2026</sub>
</div>

<!-- Enlaces -->
[jira]: https://edgarstiven46.atlassian.net/jira/software/projects/PC2/summary
[drive-scrum]: https://drive.google.com/drive/folders/1OTw-S8sELwg_1CMO6xI859LAtZ2lfiBJ?usp=sharing
[drive-presentaciones]: https://drive.google.com/drive/folders/1araqFf_ykwrOPli5Fm4iY0MWuk3SZzYu?usp=sharing
