# Evidencias Sprint 2 · Servidores internos y DMZ

Capturas de la implementación de los servicios del Sprint 2 (del 30/11/2026 al 05/12/2026): los servidores internos de la red SERVIDORES (`10.10.20.0/24`) y los servicios publicados en la DMZ (`10.10.30.0/24`), detrás del perímetro en alta disponibilidad construido en el Sprint 1.

> **Estado:** en curso. Esta carpeta se completa a medida que se construye cada máquina.

## Alcance

| Zona | Responsable | Servicios | Pilar principal |
| :-- | :-- | :-- | :-: |
| SERVIDORES `10.10.20.0/24` | Farid España | DNS primario y secundario, base de datos con réplica, almacenamiento TrueNAS con réplica | Integridad |
| DMZ `10.10.30.0/24` | Edgar García | Portal web en alta disponibilidad, correo (MX1 y MX2) | Disponibilidad |
| Perímetro | Johnny Ortiz | Reglas de pfSense para los nuevos flujos, NAT de publicación y WebFilter | Confidencialidad |

Los servicios de la DMZ se publican por el Edge hacia las VIP CARP de la WAN: el portal y MX1 por `192.168.100.4` y MX2 por `192.168.100.5` (ver [`Scripts/edge-fw.sh`](../Scripts/edge-fw.sh)).

## Cómo está organizado

Se sigue la misma convención del [Sprint 1](../Evidencias_Sprint1/README.md):

- Una carpeta por máquina, numerada en el orden en que se construye (`00_`, `01_`...).
- Dentro de cada máquina, una subcarpeta por fase con la letra del paso de la guía (`A_crear-VM`, `B_instalar-...`).
- Archivos numerados de forma continua dentro de cada máquina (`001`, `002`...).
- Si la captura corresponde a una pedida en la guía, el nombre termina con su código, por ejemplo `__DNS-04`.
- Las verificaciones hechas desde otra máquina empiezan con el nombre de esa máquina, por ejemplo `pfSense-1_`.
- `indice_evidencias.csv` relaciona cada archivo con su nombre original para rastrear la hora exacta.
- Las capturas con contraseñas, llaves o tokens visibles no se suben; se reemplazan por una equivalente con el dato oculto.

## Máquinas

| Carpeta | Máquina | Zona | Capturas | Estado |
| :-- | :-- | :-- | :-: | :-: |
| *(por agregar)* | | | | |

## Pruebas de la tríada de este sprint

| Pilar | Prueba | Evidencia |
| :-- | :-- | :-- |
| C | Conexión desde USUARIOS a la base de datos denegada y registrada | *(pendiente)* |
| C | Certificado válido en el portal emitido por la CA interna | *(pendiente)* |
| I | Escritura en el primario visible en la réplica y consulta del retardo | *(pendiente)* |
| I | Transferencia de zona DNS solo hacia el secundario | *(pendiente)* |
| D | El portal sigue respondiendo al detener uno de los nodos | *(pendiente)* |
| D | Entrega de correo por MX2 cuando MX1 no está disponible | *(pendiente)* |

## Cambios de orden respecto a la hora de captura

| Capturas | Se tomaron | Quedaron en | Motivo |
| --- | --- | --- | --- |
| *(se documentan al cerrar el sprint)* | | | |
