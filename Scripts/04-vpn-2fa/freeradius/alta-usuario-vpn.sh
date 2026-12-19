#!/bin/sh
# Crea un usuario de VPN con doble factor. Uso: sudo ./alta-usuario-vpn.sh <usuario>
set -e
U="$1"; [ -n "$U" ] || { echo "Uso: $0 <usuario>"; exit 1; }
adduser --shell /usr/sbin/nologin --gecos "" "$U"            # pide la contrasena de VPN
install -d -o freerad -g freerad -m 700 /etc/freeradius/3.0/totp/"$U"
sudo -u freerad google-authenticator -t -d -f -r 3 -R 30 -w 3 -s /etc/freeradius/3.0/totp/"$U"/.google_authenticator
echo "Escanea el codigo QR con la app de autenticacion. Prueba: radtest $U '<clave><codigo>' 127.0.0.1 0 testing123"
