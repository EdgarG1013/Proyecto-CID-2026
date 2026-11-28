# Keys · Llaves públicas y certificados

Material criptográfico **público** del laboratorio: llaves SSH públicas de los integrantes y certificados de la autoridad interna. Sirve para el acceso administrativo con llaves (requerimiento 3.2, endurecimiento de servidores) y para que los clientes confíen en los certificados HTTPS, SMTPS e IMAPS del dominio `tempest.lab`.

## Qué va aquí

| Tipo | Formato | Ejemplo de nombre |
| :-- | :-- | :-- |
| Llave SSH pública de un integrante | `.pub` | `johnny_ed25519.pub` |
| Certificado de la CA interna | `.crt` / `.pem` | `tempest-lab-ca.crt` |
| Certificado de un servicio | `.crt` / `.pem` | `portal.tempest.lab.crt` |

## Qué NO va aquí

- Llaves SSH privadas (`id_ed25519`, `id_rsa` o cualquier archivo sin `.pub`).
- Llaves privadas de la CA o de los servicios (`.key`, `-key.pem`, `.p12`, `.pfx`).
- Contraseñas, tokens o semillas de doble factor.

Si una llave privada llega a subirse por error, se considera comprometida aunque se borre después: hay que generar una nueva, reemplazarla en los servidores y retirar la anterior del historial.

## Generar una llave SSH

```sh
ssh-keygen -t ed25519 -C "johnny@tempest.lab" -f ~/.ssh/johnny_ed25519
```

Solo se copia a esta carpeta `johnny_ed25519.pub`. La privada se queda en el equipo de cada integrante.

## Instalar una llave en un servidor

Desde el bastión `admin-vlan40` (VLAN de gestión):

```sh
ssh-copy-id -i Keys/johnny_ed25519.pub usuario@servidor.tempest.lab
```

Después, en el servidor, se desactiva el acceso por contraseña en `/etc/ssh/sshd_config`:

```
PasswordAuthentication no
PermitRootLogin no
```

## Contenido actual

| Archivo | Dueño | Uso |
| :-- | :-- | :-- |
| *(pendiente)* | | Las llaves se agregan en el Sprint 2, al desplegar los servidores |
