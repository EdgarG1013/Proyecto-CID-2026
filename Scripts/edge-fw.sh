#!/bin/sh
# Limpiar
iptables -F; iptables -t nat -F
# Política por defecto
iptables -P INPUT DROP
iptables -P FORWARD DROP
iptables -P OUTPUT ACCEPT
# Entrada al propio Edge
iptables -A INPUT -i lo -j ACCEPT
iptables -A INPUT -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT
iptables -A INPUT -p icmp -j ACCEPT
iptables -A INPUT -i eth1 -p tcp --dport 22 -j ACCEPT   # SSH solo desde tránsito
# Salida a Internet de la red de tránsito (pfSense)
iptables -t nat -A POSTROUTING -o eth0 -s 192.168.100.0/29 -j MASQUERADE
# Publicación: portal y MX1 por .10 -> VIP WAN .4 ; MX2 por .11 -> VIP .5
iptables -t nat -A PREROUTING -i eth0 -d 10.0.2.10 -p tcp -m multiport --dports 25,443 -j DNAT --to-destination 192.168.100.4
iptables -t nat -A PREROUTING -i eth0 -d 10.0.2.11 -p tcp --dport 25 -j DNAT --to-destination 192.168.100.5
# Reenvío
iptables -A FORWARD -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT
iptables -A FORWARD -i eth1 -o eth0 -s 192.168.100.0/29 -j ACCEPT
iptables -A FORWARD -i eth0 -o eth1 -m conntrack --ctstate DNAT -j ACCEPT
iptables -A FORWARD -m limit --limit 5/min -j LOG --log-prefix "EDGE-DROP "