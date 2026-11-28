# Scripts · Automatización del laboratorio

Scripts usados para configurar las máquinas del laboratorio. Cada script se versiona aquí con el mismo contenido que tiene instalado la máquina, para poder reconstruirla y revisar cualquier cambio.

| Script | Máquina | Sprint | Función |
| :-- | :-- | :-: | :-- |
| [`edge-fw.sh`](edge-fw.sh) | Edge (Alpine 3.24) | 1 | Router NAT y cortafuegos del Internet simulado |

## edge-fw.sh

Convierte la VM **Edge** en el router que separa el Internet simulado (`inet-lab`, `10.0.2.0/24`) de la red de tránsito de los pfSense (`192.168.100.0/29`).

### Interfaces

| Interfaz | Red | IP |
| :-- | :-- | :-- |
| `eth0` | inet-lab (red NAT de VirtualBox) | `10.0.2.10/24` y `10.0.2.11/24` |
| `eth1` | Tránsito (red interna) | `192.168.100.1/29` |

### Qué hace

| Bloque | Regla | Pilar CID |
| :-- | :-- | :-: |
| Política por defecto | `INPUT` y `FORWARD` en `DROP`, `OUTPUT` en `ACCEPT` | C |
| Entrada al Edge | Permite loopback, conexiones establecidas, ICMP y SSH **solo desde tránsito** (`eth1`) | C |
| NAT saliente | `MASQUERADE` de `192.168.100.0/29` hacia `eth0`, para que los pfSense salgan a Internet | D |
| Publicación | `10.0.2.10` puertos 25 y 443 → VIP WAN `192.168.100.4` (portal y MX1); `10.0.2.11` puerto 25 → VIP `192.168.100.5` (MX2) | D |
| Reenvío | Permite tránsito → Internet, respuestas establecidas y el tráfico ya traducido por DNAT | C/D |
| Registro | Registra lo que se descarta con el prefijo `EDGE-DROP`, limitado a 5 por minuto | I |

La publicación apunta a las **VIP CARP** y no a la IP de un nodo, así que si pfSense-1 falla, pfSense-2 toma la VIP y los servicios publicados siguen respondiendo.

### Uso

En el Edge, como `root`:

```sh
# Habilitar el reenvío de paquetes (persistente)
echo "net.ipv4.ip_forward = 1" >> /etc/sysctl.conf
sysctl -p

# Aplicar las reglas
sh /root/edge-fw.sh

# Guardarlas y cargarlas en cada arranque
/etc/init.d/iptables save
rc-update add iptables default

# Verificar
iptables -L -v -n
iptables -t nat -L -v -n
```

Para ver lo que el cortafuegos descarta: `dmesg | grep EDGE-DROP`.

### Evidencias

[`Evidencias_Sprint1/01_Edge/D_router-NAT-y-cortafuegos`](../Evidencias_Sprint1/01_Edge/D_router-NAT-y-cortafuegos/): aplicación y carga al arranque (EDGE-10), tabla NAT con `MASQUERADE` y `DNAT` (EDGE-11) y persistencia tras reiniciar (EDGE-12).

## Convenciones para nuevos scripts

- Nombre en minúsculas con guiones: `<maquina>-<funcion>.sh`.
- Comentarios en español al inicio de cada bloque.
- Sin contraseñas, llaves ni tokens dentro del script; si hacen falta, se leen de variables de entorno o de un archivo que no se sube.
- Agregar una fila a la tabla de arriba con la máquina, el sprint y su función.
