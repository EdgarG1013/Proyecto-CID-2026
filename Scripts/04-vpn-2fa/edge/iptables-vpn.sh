#!/bin/sh
# Edge (Alpine): publica OpenVPN (UDP 1194) en la VIP WAN de pfSense
iptables -t nat -A PREROUTING -i eth0 -d 10.0.2.10 -p udp --dport 1194 -j DNAT --to-destination 192.168.100.4:1194
iptables -A FORWARD -i eth0 -o eth1 -p udp -d 192.168.100.4 --dport 1194 -j ACCEPT    # solo si FORWARD es DROP
/etc/init.d/iptables save
