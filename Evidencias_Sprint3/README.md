# Evidencias Sprint 3 · Gestión, monitoreo y pruebas finales

Capturas del Sprint 3 (del 07/12/2026 al 12/12/2026): integración del laboratorio completo, monitoreo con alertas, registro centralizado, acceso administrativo seguro y las pruebas que demuestran cada control de la tríada CID en la sustentación.

> **Estado:** pendiente. Empieza al cerrar el Sprint 2.

## Alcance

| Frente | Responsable | Contenido | Pilar principal |
| :-- | :-- | :-- | :-: |
| Integración | Todo el equipo | Unión del perímetro, los servidores internos y la DMZ, construidos en equipos distintos con el mismo direccionamiento | — |
| Monitoreo e integridad | Edgar García | Métricas, umbrales y alertas; monitoreo de integridad de archivos; registro centralizado con NTP | Disponibilidad / Integridad |
| Acceso administrativo | Johnny Ortiz | VPN con doble factor; paneles solo accesibles desde la VLAN de gestión | Confidencialidad |
| Respaldos y continuidad | Farid España | Esquema 3-2-1, snapshots, restauración con RTO y RPO medidos | Integridad |

## Cómo está organizado

Igual que el [Sprint 1](../Evidencias_Sprint1/README.md), con una carpeta adicional para las pruebas finales:

- `00_` a `0N_`: una carpeta por máquina o servicio configurado en el sprint, con subcarpetas por fase (`A_`, `B_`...).
- `Pruebas_CID/`: una subcarpeta por prueba de la matriz de cobertura, con la captura del resultado esperado y del obtenido.
- Archivos numerados dentro de cada carpeta y con el código de la guía al final cuando aplique (`__MON-03`).
- `indice_evidencias.csv` relaciona cada archivo con su nombre original.
- Sin contraseñas, llaves, tokens ni códigos de doble factor visibles.

## Matriz de pruebas de la tríada

Cada control declarado en el informe se demuestra en vivo en la sustentación. Esta tabla enlaza la evidencia de cada uno.

| Pilar | Control | Prueba | Evidencia |
| :-: | :-- | :-- | :-- |
| C | Segmentación con denegación por defecto | Conexión desde USUARIOS a la base de datos denegada | *(pendiente)* |
| C | Cifrado en tránsito y en reposo | Certificado válido en el portal y volumen de datos cifrado | *(pendiente)* |
| C | VPN con doble factor y gestión por VLAN 40 | Panel de administración inaccesible desde Internet | *(pendiente)* |
| I | Replicación verificada | Retardo de réplica y escritura de prueba en el primario | *(pendiente)* |
| I | Integridad de archivos con alerta | Alerta al modificar un archivo monitoreado | *(pendiente)* |
| I | Registro centralizado y NTP | Eventos correlacionados con marca de tiempo consistente | *(pendiente)* |
| I | Restauración probada | Restauración desde snapshot con suma de verificación idéntica | *(pendiente)* |
| D | Alta disponibilidad del portal | El servicio sigue disponible al detener un nodo | *(pendiente)* |
| D | Failover de la base de datos | Promoción de la réplica sin pérdida de transacciones | *(pendiente)* |
| D | Alta disponibilidad del perímetro | Conmutación de la VIP del gateway de pfSense-1 a pfSense-2 | *(pendiente)* |
| D | Monitoreo con umbrales | Alerta recibida al superar un umbral | *(pendiente)* |

## Cambios de orden respecto a la hora de captura

| Capturas | Se tomaron | Quedaron en | Motivo |
| --- | --- | --- | --- |
| *(se documentan al cerrar el sprint)* | | | |
