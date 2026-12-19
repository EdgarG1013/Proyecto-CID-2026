#!/bin/sh
# Configura FreeRADIUS con PAM + Google Authenticator en GESTION (10.10.40.10). Ejecutar con sudo.
set -e
apt install -y freeradius libpam-google-authenticator
ln -sf /etc/freeradius/3.0/mods-available/pam /etc/freeradius/3.0/mods-enabled/pam
usermod -aG shadow freerad
# Todo usuario se valida con PAM
grep -q '^DEFAULT Auth-Type := PAM' /etc/freeradius/3.0/mods-config/files/authorize || \
  sed -i '1i DEFAULT Auth-Type := PAM' /etc/freeradius/3.0/mods-config/files/authorize
sed -i 's/^#\s*pam$/\tpam/' /etc/freeradius/3.0/sites-enabled/default
cp pam.d-radiusd /etc/pam.d/radiusd && sed -i '/^#/d' /etc/pam.d/radiusd
ufw allow from 10.10.40.2 to any port 1812 proto udp
ufw allow from 10.10.40.3 to any port 1812 proto udp
echo "Falta: agregar clients.conf.fragmento con el secreto real y reiniciar: systemctl restart freeradius"
