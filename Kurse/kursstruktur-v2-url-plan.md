# Kursstruktur informatik-pruefung.de – Version 2.0
# Review + Ergänzungen + vollständiger URL-Plan
# Base: https://informatik-pruefung.de/kurse/[kurs-slug]/lektionen/[lektion-slug]/

---

## WAS NEU HINZUGEKOMMEN IST (Review-Ergänzungen)

### Fehlende Kurse identifiziert:

**Neu in Themenbereich 3 (IT-Sicherheit):**
- Kurs: Penetration Testing & Ethical Hacking (Grundlagen) [FISI/FIAE]
  → OSINT, Reconnaissance, Nmap, Metasploit-Überblick, Reporting
  → Rahmenplan A6b, A6c

**Neu in Themenbereich 4 (Netzwerke):**
- Kurs: IPv6 – Vollständiger Überblick [beide]
  → War bisher nur eine Lektion in Subnetting, verdient eigenen Kurs
  → Rahmenplan A8b, C2b
- Kurs: Netzwerk-Troubleshooting & Diagnose [FISI]
  → ping, traceroute, nslookup, Wireshark-Grundlagen, tcpdump
  → Rahmenplan C2a, C2b

**Neu in Themenbereich 5 (Server):**
- Kurs: Active Directory vertieft [FISI]
  → Vertiefung: Forests, Trusts, Sites, Replikation, AD-Sicherheit
  → Rahmenplan C3a, C3c
- Kurs: PKI & Zertifikatsverwaltung [FISI]
  → CA-Hierarchien, Zertifikate ausstellen/widerrufen, ADCS, Let's Encrypt
  → Rahmenplan A6b, C2c

**Neu in Themenbereich 6 (Datenbanken):**
- Kurs: NoSQL – MongoDB, Redis, Grundlagen [FIAE]
  → Dokumenten-DB, Key-Value, Aggregation Pipeline
  → Rahmenplan A4e

**Neu in Themenbereich 7 (Programmierung):**
- Kurs: API-Entwicklung & REST [FIAE]
  → OpenAPI, Authentifizierung (JWT, OAuth2), Versionierung
  → Rahmenplan B1f
- Kurs: Reguläre Ausdrücke & Textverarbeitung [FIAE]
  → Regex-Syntax, Anwendungsfälle in Python/JS/grep
  → Rahmenplan A4b

**Neu in Themenbereich 9 (Betrieb):**
- Kurs: IT-Dokumentation [beide]
  → Betriebshandbuch, Netzwerkdokumentation, Übergabeprotokolle
  → Rahmenplan A8f (bisher "kursübergreifend" – verdient eigenen Kurs)

**Neu in Themenbereich 10 (BWL):**
- Kurs: Projektdokumentation & Abschlussbericht [beide]
  → IHK-Projektdokumentation, Aufbau, Zeitplanung, Anhänge
  → Rahmenplan A1a–A1c (sehr prüfungsrelevant!)

**Neu: Themenbereich 12 (Prüfungsvorbereitung)**
- Kurs: AP Teil 1 – Ganzheitliche Aufgabe Vorbereitung [beide]
- Kurs: AP Teil 2 – Situationsaufgaben Vorbereitung [FIAE / FISI getrennt]
- Kurs: Abschlussprojekt – Dokumentation schreiben [beide]

---

## VOLLSTÄNDIGE KURSSTRUKTUR V2 MIT URL-SLUGS

Base-URL: https://informatik-pruefung.de/kurse/[KURS-SLUG]/lektionen/[LEKTION-SLUG]/

---

### THEMENBEREICH 1: Projektmanagement & Arbeitsmethoden

#### K01 – Projektmanagement-Methoden
Kurs-Slug: projektmanagement-methoden
Rahmenplan: A1a, A1b, A1c | Zielgruppe: beide
Querverweise: K02 (Wirtschaftlichkeit), K50 (IHK-Doku)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Warum Projekte scheitern | warum-projekte-scheitern |
| 2 | Klassisches PM: Phasen, Meilensteine, Projektauftrag | klassisches-projektmanagement |
| 3 | Wasserfall-Modell | wasserfall-modell |
| 4 | Agile Methoden: Scrum | scrum-rollen-events-artefakte |
| 5 | Kanban: Boards, WIP-Limits | kanban |
| 6 | Hybrides Projektmanagement | hybrides-projektmanagement |
| 7 | Netzplan & kritischer Pfad | netzplan-kritischer-pfad |
| 8 | Gantt-Diagramm | gantt-diagramm |
| 9 | Projektstrukturplan (PSP) | projektstrukturplan |
| 10 | IHK-Aufgaben Projektmanagement | ihk-aufgaben-projektmanagement |

#### K02 – Wirtschaftlichkeit & Kostenrechnung
Kurs-Slug: wirtschaftlichkeit-kostenrechnung
Rahmenplan: A1b, A1g, A1h, A7f | Zielgruppe: beide
Querverweise: K01 (PM), K04 (Angebotsvergleich)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Kostenarten: Personal, Sach, Gemeinkosten | kostenarten |
| 2 | Stundensatz und Tagessatz berechnen | stundensatz-tagessatz |
| 3 | Break-Even-Analyse und Amortisation | break-even-analyse |
| 4 | ROI berechnen | return-on-investment |
| 5 | Total Cost of Ownership (TCO) | total-cost-of-ownership |
| 6 | Nutzwertanalyse | nutzwertanalyse |
| 7 | Soll-Ist-Vergleich und Abweichungsanalyse | soll-ist-vergleich |
| 8 | Earned-Value-Methode | earned-value-methode |
| 9 | Investitionsrechnung: statisch vs. dynamisch | investitionsrechnung |
| 10 | IHK-Aufgaben Wirtschaftlichkeit | ihk-aufgaben-wirtschaftlichkeit |

#### K03 – Qualitätsmanagement & Verbesserungsprozesse
Kurs-Slug: qualitaetsmanagement
Rahmenplan: A5a, A5b, A5c | Zielgruppe: beide
Querverweise: K29 (Testen), K01 (PM)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Was ist Qualität? ISO 25010, ISO 9001 | was-ist-qualitaet |
| 2 | QS vs. QM – Unterschiede | qs-vs-qm |
| 3 | Testmethoden: Black-Box, White-Box | testmethoden-ueberblick |
| 4 | Ishikawa-Diagramm | ishikawa-diagramm |
| 5 | 5-Why-Methode | fuenf-why-methode |
| 6 | PDCA-Zyklus | pdca-zyklus |
| 7 | KVP – Kontinuierlicher Verbesserungsprozess | kvp |
| 8 | Soll-Ist-Vergleich und KPIs im QM | kpis-im-qm |
| 9 | Testprotokoll und QS-Dokumentation | testprotokoll-dokumentation |
| 10 | IHK-Aufgaben Qualitätsmanagement | ihk-aufgaben-qualitaet |

#### K04 – Angebotsvergleich & Beschaffung
Kurs-Slug: angebotsvergleich-beschaffung
Rahmenplan: A1f, A2a, A3b | Zielgruppe: beide
Querverweise: K02 (Wirtschaftlichkeit), K09 (IT-Recht)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Beschaffungsprozess | beschaffungsprozess |
| 2 | Lastenheft und Pflichtenheft | lastenheft-pflichtenheft |
| 3 | Angebote einholen und strukturieren | angebote-einholen |
| 4 | Quantitativer Angebotsvergleich | quantitativer-angebotsvergleich |
| 5 | Qualitativer Angebotsvergleich | qualitativer-angebotsvergleich |
| 6 | Make-or-Buy-Entscheidung | make-or-buy |
| 7 | Lizenzmodelle | lizenzmodelle |
| 8 | Lieferantenauswahl und -bewertung | lieferantenbewertung |
| 9 | Vertragsarten im IT-Umfeld | vertragsarten-it |
| 10 | IHK-Aufgaben Angebotsvergleich | ihk-aufgaben-angebotsvergleich |

---

### THEMENBEREICH 2: IT-Recht & Datenschutz

#### K05 – DSGVO
Kurs-Slug: dsgvo-datenschutz
Rahmenplan: A6a, A6d, A1g | Zielgruppe: beide
Querverweise: K09 (IT-Recht), K11 (IT-Sicherheit Grundlagen)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Entstehung und Ziele der DSGVO | entstehung-dsgvo |
| 2 | Grundprinzipien der DSGVO | grundprinzipien-dsgvo |
| 3 | Betroffenenrechte | betroffenenrechte |
| 4 | TOMs – Technische und organisatorische Maßnahmen | technische-organisatorische-massnahmen |
| 5 | Auftragsverarbeitungsvertrag (AVV) | auftragsverarbeitungsvertrag |
| 6 | Datenpanne: Meldepflichten und Fristen | datenpanne-meldepflichten |
| 7 | Datenschutzbeauftragter | datenschutzbeauftragter |
| 8 | DSGVO im Entwicklungskontext | dsgvo-entwicklung-privacy-by-design |
| 9 | Bußgelder und Praxisfälle | bussgeld-praxisfaelle |
| 10 | IHK-Aufgaben DSGVO | ihk-aufgaben-dsgvo |

#### K06 – IT-Recht
Kurs-Slug: it-recht-lizenzen
Rahmenplan: A1g, A4a, C3b | Zielgruppe: beide
Querverweise: K05 (DSGVO), K04 (Beschaffung)

| # | Lektion | Slug |
|---|---------|------|
| 1 | BGB-Grundlagen für IT | bgb-grundlagen-it |
| 2 | Werkvertrag vs. Dienstvertrag vs. Kaufvertrag | vertragstypen-vergleich |
| 3 | Gewährleistung, Garantie, Haftung | gewaehrleistung-garantie-haftung |
| 4 | Softwarelizenzmodelle | softwarelizenzmodelle |
| 5 | Urheberrecht in der IT | urheberrecht-it |
| 6 | Open-Source-Lizenzen: Copyleft vs. permissiv | open-source-lizenzen |
| 7 | SLA – Service Level Agreement | service-level-agreement |
| 8 | Outsourcing und Cloud: rechtliche Aspekte | outsourcing-cloud-recht |
| 9 | Lizenz-Audit | lizenz-audit |
| 10 | IHK-Aufgaben IT-Recht | ihk-aufgaben-it-recht |

---

### THEMENBEREICH 3: IT-Sicherheit

#### K07 – IT-Sicherheit Grundlagen & Bedrohungen
Kurs-Slug: it-sicherheit-grundlagen
Rahmenplan: A6a, A6b, A6c | Zielgruppe: beide
Querverweise: K08 (Kryptografie), K10 (Firewalls), K11 (Zugriffsrechte), K16 (VPN)

| # | Lektion | Slug |
|---|---------|------|
| 1 | CIA-Triad | cia-triad |
| 2 | Angriffsvektoren: Malware, Phishing, Social Engineering | angriffsvektoren |
| 3 | Malware-Typen im Detail | malware-typen |
| 4 | DDoS-Angriffe | ddos-angriffe |
| 5 | Man-in-the-Middle und Replay-Angriffe | man-in-the-middle |
| 6 | Schwachstellenmanagement: CVE, CVSS | schwachstellenmanagement-cve-cvss |
| 7 | BSI-Grundschutz | bsi-grundschutz |
| 8 | IT-Sicherheitskonzept: Schutzbedarfsanalyse | schutzbedarfsanalyse |
| 9 | Security Awareness | security-awareness |
| 10 | IHK-Aufgaben IT-Sicherheit | ihk-aufgaben-it-sicherheit |

#### K08 – Verschlüsselung & Kryptografie
Kurs-Slug: verschluesselung-kryptografie
Rahmenplan: A6b, C2c | Zielgruppe: beide
Querverweise: K07 (IT-Sicherheit), K10 (Firewalls), K16 (VPN), K23 (PKI)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Grundbegriffe der Kryptografie | grundbegriffe-kryptografie |
| 2 | Symmetrische Verschlüsselung: AES, DES | symmetrische-verschluesselung |
| 3 | Asymmetrische Verschlüsselung: RSA | asymmetrische-verschluesselung |
| 4 | Hybridverschlüsselung | hybridverschluesselung |
| 5 | Hash-Funktionen: MD5, SHA | hash-funktionen |
| 6 | Digitale Signatur und Zertifikate (X.509) | digitale-signatur-zertifikate |
| 7 | Public Key Infrastructure (PKI) | public-key-infrastructure |
| 8 | TLS/SSL: HTTPS Handshake | tls-ssl-https-handshake |
| 9 | Ende-zu-Ende-Verschlüsselung | ende-zu-ende-verschluesselung |
| 10 | IHK-Aufgaben Kryptografie | ihk-aufgaben-kryptografie |

#### K09 – Firewalls, IDS/IPS & Netzwerksicherheit
Kurs-Slug: firewalls-ids-ips
Rahmenplan: A6b, C2c | Zielgruppe: FISI
Querverweise: K07 (IT-Sicherheit), K16 (VPN), K10 (Zugriffsrechte)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Sicherheitszonen: DMZ, intern, extern | sicherheitszonen-dmz |
| 2 | Paketfilter-Firewall | paketfilter-firewall |
| 3 | Stateful Inspection | stateful-inspection |
| 4 | Next Generation Firewall | next-generation-firewall |
| 5 | IDS vs. IPS | ids-vs-ips |
| 6 | Firewall-Regelwerk lesen und erstellen | firewall-regelwerk |
| 7 | Proxy-Server: Forward und Reverse Proxy | proxy-server |
| 8 | Netzwerksegmentierung | netzwerksegmentierung |
| 9 | Zero-Trust-Architektur | zero-trust-architektur |
| 10 | IHK-Aufgaben Netzwerksicherheit | ihk-aufgaben-netzwerksicherheit |

#### K10 – Zugriffsrechte & Berechtigungskonzepte
Kurs-Slug: zugriffsrechte-berechtigungskonzepte
Rahmenplan: A9a, C3c | Zielgruppe: beide
Querverweise: K07 (IT-Sicherheit), K21 (Windows Server), K16 (VPN)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Authentifizierung: Faktoren, MFA | authentifizierung-mfa |
| 2 | Autorisierung nach dem Login | autorisierung |
| 3 | RBAC – Rollenbasierte Zugriffskontrolle | rbac |
| 4 | ABAC – Attributbasierte Zugriffskontrolle | abac |
| 5 | Access Control Lists (ACL) | access-control-lists |
| 6 | Active Directory: Benutzer, Gruppen, OUs | active-directory-grundlagen |
| 7 | Gruppenrichtlinien (GPO) | gruppenrichtlinien-gpo |
| 8 | Privileged Access Management (PAM) | privileged-access-management |
| 9 | Berechtigungsmatrix erstellen | berechtigungsmatrix |
| 10 | IHK-Aufgaben Berechtigungskonzepte | ihk-aufgaben-berechtigungskonzepte |

#### K11 – Sichere Softwareentwicklung (Secure Coding)
Kurs-Slug: secure-coding
Rahmenplan: B2a, A6b | Zielgruppe: FIAE
Querverweise: K07 (IT-Sicherheit), K08 (Kryptografie), K27 (Softwarearchitektur)

| # | Lektion | Slug |
|---|---------|------|
| 1 | OWASP Top 10 | owasp-top-10 |
| 2 | SQL-Injection | sql-injection |
| 3 | Cross-Site Scripting (XSS) | cross-site-scripting |
| 4 | CSRF verhindern | csrf |
| 5 | Broken Authentication | broken-authentication |
| 6 | Input-Validierung und Sanitizing | input-validierung |
| 7 | Passwörter richtig hashen | passwoerter-hashen |
| 8 | Security Headers und CSP | security-headers-csp |
| 9 | Dependency Management | dependency-management |
| 10 | IHK-Aufgaben Secure Coding | ihk-aufgaben-secure-coding |

#### K12 – Penetration Testing & Ethical Hacking (NEU)
Kurs-Slug: penetration-testing
Rahmenplan: A6b, A6c | Zielgruppe: FISI/FIAE
Querverweise: K07 (IT-Sicherheit), K09 (Firewalls), K11 (Secure Coding)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Was ist Penetration Testing? Legal und ethisch | was-ist-penetration-testing |
| 2 | Phasen eines Pentests: Reconnaissance bis Report | phasen-pentest |
| 3 | OSINT: Informationen aus öffentlichen Quellen | osint |
| 4 | Netzwerk-Scanning mit Nmap | nmap-grundlagen |
| 5 | Schwachstellen finden: Nessus, OpenVAS Überblick | schwachstellen-scanner |
| 6 | Web-Application-Testing: OWASP-Methodik | webapp-testing |
| 7 | Password-Angriffe: Brute Force, Dictionary, Rainbow Tables | password-angriffe |
| 8 | Metasploit Framework – Überblick | metasploit-ueberblick |
| 9 | Pentest-Bericht schreiben | pentest-bericht |
| 10 | IHK-Aufgaben Penetration Testing | ihk-aufgaben-pentesting |

---

### THEMENBEREICH 4: Netzwerke & Kommunikation

#### K13 – OSI-Modell & TCP/IP
Kurs-Slug: osi-modell-tcp-ip
Rahmenplan: A8a, A8b, C2a | Zielgruppe: beide
Querverweise: K14 (Subnetting), K15 (Protokolle), K16 (VPN)

| # | Lektion | Slug |
|---|---------|------|
| 1 | OSI-Referenzmodell: warum 7 Schichten? | osi-referenzmodell |
| 2 | Schicht 1: Bitübertragung | schicht-1-bitübertragung |
| 3 | Schicht 2: Sicherung, MAC, Ethernet | schicht-2-sicherung |
| 4 | Schicht 3: Vermittlung, IP, Routing | schicht-3-vermittlung |
| 5 | Schicht 4: Transport, TCP vs. UDP | schicht-4-transport |
| 6 | Schichten 5–7: Session, Präsentation, Anwendung | schichten-5-bis-7 |
| 7 | TCP/IP-Stack in der Praxis | tcp-ip-stack |
| 8 | Datenkapselung und Dekapselung | datenkapselung |
| 9 | OSI vs. TCP/IP | osi-vs-tcp-ip |
| 10 | IHK-Aufgaben OSI & TCP/IP | ihk-aufgaben-osi |

#### K14 – IP-Adressierung & Subnetting
Kurs-Slug: ip-adressierung-subnetting
Rahmenplan: A8b, C2b | Zielgruppe: beide
Querverweise: K13 (OSI), K16 (VPN), K17 (Switching), K19 (IPv6)

| # | Lektion | Slug |
|---|---------|------|
| 1 | IPv4-Grundlagen: Aufbau und Oktette | ipv4-grundlagen |
| 2 | Netzklassen A, B, C | netzklassen |
| 3 | Subnetzmaske | subnetzmaske |
| 4 | CIDR-Notation | cidr-notation |
| 5 | Subnetting Schritt für Schritt | subnetting-schritt-fuer-schritt |
| 6 | Netzadresse, Broadcast, Hosts berechnen | netzadresse-broadcast-hosts |
| 7 | VLSM – Variable Length Subnet Mask | vlsm |
| 8 | Private IP-Bereiche und NAT | private-ip-bereiche-nat |
| 9 | IPv6: Aufbau und Schreibweise | ipv6-einfuehrung |
| 10 | IHK-Subnetting-Aufgaben | ihk-aufgaben-subnetting |

#### K15 – Netzwerkprotokolle
Kurs-Slug: netzwerkprotokolle
Rahmenplan: A8b, C2a | Zielgruppe: beide
Querverweise: K13 (OSI), K14 (Subnetting), K16 (VPN)

| # | Lektion | Slug |
|---|---------|------|
| 1 | DNS: Domain Name System | dns-domain-name-system |
| 2 | DNS-Eintragstypen: A, AAAA, MX, CNAME | dns-eintragstypen |
| 3 | DHCP: automatische IP-Vergabe | dhcp-ip-vergabe |
| 4 | HTTP vs. HTTPS | http-vs-https |
| 5 | HTTP-Statuscodes | http-statuscodes |
| 6 | FTP, SFTP, FTPS | ftp-sftp-ftps |
| 7 | SMTP, POP3, IMAP | smtp-pop3-imap |
| 8 | NTP: Zeitserver | ntp-zeitserver |
| 9 | SNMP: Netzwerkgeräte überwachen | snmp |
| 10 | IHK-Aufgaben Netzwerkprotokolle | ihk-aufgaben-protokolle |

#### K16 – VPN – Virtual Private Networks
Kurs-Slug: virtual-private-network-vpn
Rahmenplan: A6b, C2c | Zielgruppe: FISI
Querverweise: K07 (IT-Sicherheit), K08 (Kryptografie), K09 (Firewalls), K13 (OSI), K14 (Subnetting)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Warum VPN? | warum-vpn |
| 2 | Site-to-Site VPN | site-to-site-vpn |
| 3 | Remote-Access VPN | remote-access-vpn |
| 4 | IPsec: AH vs. ESP, Modi | ipsec-ah-esp-modi |
| 5 | IKEv2 – Schlüsselaustausch | ikev2-schluesselaustausch |
| 6 | SSL/TLS-VPN: OpenVPN | ssl-tls-vpn-openvpn |
| 7 | WireGuard | wireguard |
| 8 | Split Tunneling | split-tunneling |
| 9 | VPN-Sicherheitsbetrachtung | vpn-sicherheitsbetrachtung |
| 10 | IHK-Aufgaben VPN | ihk-aufgaben-vpn |
| 11 | Prüfungsvorbereitung VPN | pruefungsvorbereitung-vpn |

#### K17 – Switching & VLANs
Kurs-Slug: switching-vlans
Rahmenplan: C2b | Zielgruppe: FISI
Querverweise: K13 (OSI), K14 (Subnetting), K18 (Routing)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Switch vs. Hub vs. Bridge | switch-hub-bridge |
| 2 | MAC-Adresstabelle | mac-adresstabelle |
| 3 | Spanning Tree Protocol (STP) | spanning-tree-protocol |
| 4 | VLAN-Grundlagen | vlan-grundlagen |
| 5 | Tagged vs. Untagged Ports | tagged-untagged-ports |
| 6 | Inter-VLAN-Routing | inter-vlan-routing |
| 7 | Port-Security | port-security |
| 8 | Link Aggregation (LACP) | link-aggregation-lacp |
| 9 | Switch-Konfiguration (Cisco IOS) | switch-konfiguration-cisco |
| 10 | IHK-Aufgaben Switching & VLANs | ihk-aufgaben-switching |

#### K18 – Routing & Routing-Protokolle
Kurs-Slug: routing-protokolle
Rahmenplan: A8b, C2a | Zielgruppe: FISI
Querverweise: K13 (OSI), K14 (Subnetting), K17 (Switching)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Was macht ein Router? | was-macht-ein-router |
| 2 | Routing-Tabelle lesen | routing-tabelle |
| 3 | Statisches Routing | statisches-routing |
| 4 | Default Route | default-route |
| 5 | Dynamisches Routing: Grundprinzip | dynamisches-routing |
| 6 | RIP: Distance-Vector | rip-distance-vector |
| 7 | OSPF: Link-State | ospf-link-state |
| 8 | BGP: Überblick | bgp-ueberblick |
| 9 | Administrative Distance | administrative-distance |
| 10 | IHK-Aufgaben Routing | ihk-aufgaben-routing |

#### K19 – IPv6 – Vollständiger Überblick (NEU)
Kurs-Slug: ipv6-vollstaendig
Rahmenplan: A8b, C2b | Zielgruppe: beide
Querverweise: K14 (Subnetting), K13 (OSI), K15 (Protokolle)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Warum IPv6? Die Erschöpfung von IPv4 | warum-ipv6 |
| 2 | IPv6-Adressaufbau und Schreibweise | ipv6-adressaufbau |
| 3 | IPv6-Adresstypen: Unicast, Multicast, Anycast | ipv6-adresstypen |
| 4 | Subnetting mit IPv6 | ipv6-subnetting |
| 5 | Autokonfiguration: SLAAC und DHCPv6 | ipv6-autokonfiguration |
| 6 | ICMPv6 und Neighbor Discovery | icmpv6-neighbor-discovery |
| 7 | Dual Stack, Tunneling, NAT64 | dual-stack-tunneling |
| 8 | IPv6-Sicherheitsaspekte | ipv6-sicherheit |
| 9 | IPv6 in der Praxis konfigurieren (Linux/Windows) | ipv6-konfiguration-praxis |
| 10 | IHK-Aufgaben IPv6 | ihk-aufgaben-ipv6 |

#### K20 – WLAN – Wireless LAN
Kurs-Slug: wlan-wireless-lan
Rahmenplan: A8a, C2b | Zielgruppe: beide
Querverweise: K13 (OSI), K07 (IT-Sicherheit), K10 (Zugriffsrechte)

| # | Lektion | Slug |
|---|---------|------|
| 1 | WLAN-Standards 802.11a/b/g/n/ac/ax | wlan-standards |
| 2 | Frequenzbänder 2,4 / 5 / 6 GHz | frequenzbaender |
| 3 | SSID, BSS, ESS | ssid-bss-ess |
| 4 | WEP, WPA, WPA2, WPA3 | wpa-sicherheitsstandards |
| 5 | WPA2-Enterprise vs. WPA2-Personal | wpa2-enterprise-personal |
| 6 | WLAN-Infrastruktur planen | wlan-infrastruktur-planung |
| 7 | Access Point, Controller, Mesh | wlan-architekturen |
| 8 | WLAN-Interferenzen und Troubleshooting | wlan-troubleshooting |
| 9 | RADIUS-Authentifizierung (802.1X) | radius-802-1x |
| 10 | IHK-Aufgaben WLAN | ihk-aufgaben-wlan |

#### K21 – Netzwerktopologien & Verkabelung
Kurs-Slug: netzwerktopologien
Rahmenplan: A8a | Zielgruppe: beide
Querverweise: K13 (OSI), K17 (Switching)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Physische Topologien: Bus, Stern, Ring, Mesh | physische-topologien |
| 2 | Stern-Topologie in der Praxis | stern-topologie |
| 3 | Mesh-Topologie | mesh-topologie |
| 4 | LAN, MAN, WAN | lan-man-wan |
| 5 | Intranet, Extranet, Internet | intranet-extranet-internet |
| 6 | Netzwerkkabel: Kupfer und Glasfaser | netzwerkkabel |
| 7 | Strukturierte Verkabelung EN 50173 | strukturierte-verkabelung |
| 8 | Netzwerkpläne lesen und zeichnen | netzwerkplaene |
| 9 | SDN – Software-Defined Networking | software-defined-networking |
| 10 | IHK-Aufgaben Topologien | ihk-aufgaben-topologien |

#### K22 – Netzwerk-Troubleshooting & Diagnose (NEU)
Kurs-Slug: netzwerk-troubleshooting
Rahmenplan: C2a, C2b | Zielgruppe: FISI
Querverweise: K13 (OSI), K14 (Subnetting), K15 (Protokolle), K17 (Switching)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Systematische Fehlersuche im Netzwerk | systematische-fehlersuche |
| 2 | ping und ICMP verstehen | ping-icmp |
| 3 | traceroute / tracert | traceroute-tracert |
| 4 | nslookup und dig: DNS debuggen | nslookup-dig |
| 5 | netstat und ss: Verbindungen anzeigen | netstat-ss |
| 6 | Wireshark: Grundlagen der Paketanalyse | wireshark-grundlagen |
| 7 | tcpdump auf der Kommandozeile | tcpdump |
| 8 | WLAN-Diagnose: Signalstärke, Kanalüberlappung | wlan-diagnose |
| 9 | Typische Fehlerszenarien und ihre Ursachen | typische-fehlerszenarien |
| 10 | IHK-Aufgaben Troubleshooting | ihk-aufgaben-troubleshooting |

---

### THEMENBEREICH 5: Server, Betriebssysteme & Virtualisierung

#### K23 – Windows Server
Kurs-Slug: windows-server
Rahmenplan: C1b, C3a, C3c | Zielgruppe: FISI
Querverweise: K10 (Zugriffsrechte), K24 (AD vertieft), K25 (PKI)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Windows Server Editionen und Lizenzierung | windows-server-editionen |
| 2 | Rollen und Features: AD DS, DNS, DHCP, IIS | rollen-und-features |
| 3 | Active Directory installieren | active-directory-installation |
| 4 | Benutzer, Gruppen, OUs verwalten | benutzer-gruppen-ous |
| 5 | Gruppenrichtlinien (GPO) | gpo-erstellen-verknuepfen |
| 6 | Windows-Backup und -Wiederherstellung | windows-backup |
| 7 | Ereignisanzeige (Event Log) | ereignisanzeige-event-log |
| 8 | WSUS – Windows Server Update Services | wsus |
| 9 | Remote Desktop Services (RDS) | remote-desktop-services |
| 10 | IHK-Aufgaben Windows Server | ihk-aufgaben-windows-server |

#### K24 – Active Directory vertieft (NEU)
Kurs-Slug: active-directory-vertieft
Rahmenplan: C3a, C3c | Zielgruppe: FISI
Querverweise: K23 (Windows Server), K10 (Zugriffsrechte), K25 (PKI)

| # | Lektion | Slug |
|---|---------|------|
| 1 | AD-Architektur: Forest, Domain, Tree | ad-architektur |
| 2 | Trusts: Typen und Richtungen | ad-trusts |
| 3 | AD-Sites und Replikation | ad-sites-replikation |
| 4 | FSMO-Rollen | fsmo-rollen |
| 5 | Read-Only Domain Controller (RODC) | read-only-domain-controller |
| 6 | AD-Sicherheit: Tiering-Modell, Privileged Identity | ad-sicherheit-tiering |
| 7 | Kerberos und NTLM verstehen | kerberos-ntlm |
| 8 | AD-Troubleshooting: dcdiag, repadmin | ad-troubleshooting |
| 9 | Azure AD / Entra ID: Hybridszenarien | azure-ad-entra-id |
| 10 | IHK-Aufgaben Active Directory | ihk-aufgaben-active-directory |

#### K25 – PKI & Zertifikatsverwaltung (NEU)
Kurs-Slug: pki-zertifikatsverwaltung
Rahmenplan: A6b, C2c | Zielgruppe: FISI
Querverweise: K08 (Kryptografie), K16 (VPN), K23 (Windows Server)

| # | Lektion | Slug |
|---|---------|------|
| 1 | PKI-Grundlagen: CA, RA, Zertifikat | pki-grundlagen |
| 2 | X.509-Zertifikate im Detail | x509-zertifikate |
| 3 | CA-Hierarchien: Root, Intermediate, Issuing | ca-hierarchien |
| 4 | Zertifikate ausstellen und verwalten | zertifikate-ausstellen |
| 5 | Zertifikatswiderruf: CRL und OCSP | zertifikatswiderruf-crl-ocsp |
| 6 | Microsoft ADCS einrichten | adcs-windows |
| 7 | Let's Encrypt und ACME-Protokoll | lets-encrypt-acme |
| 8 | Zertifikate in der Praxis: HTTPS, VPN, E-Mail | zertifikate-praxis |
| 9 | PKI-Sicherheit und Best Practices | pki-sicherheit |
| 10 | IHK-Aufgaben PKI | ihk-aufgaben-pki |

#### K26 – Linux – Grundlagen & Serveradministration
Kurs-Slug: linux-serveradministration
Rahmenplan: C1b, A10c | Zielgruppe: FISI
Querverweise: K28 (Virtualisierung), K32 (Automatisierung)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Linux-Distributionen | linux-distributionen |
| 2 | Dateisystem-Hierarchie | dateisystem-hierarchie |
| 3 | Grundlegende Kommandos | grundlegende-kommandos |
| 4 | Benutzerverwaltung | benutzerverwaltung-linux |
| 5 | Paketverwaltung: apt, yum/dnf | paketverwaltung |
| 6 | Dienste verwalten mit systemd | systemd-dienste |
| 7 | Netzwerkkonfiguration unter Linux | netzwerkkonfiguration-linux |
| 8 | Berechtigungen: rwx, SUID, Sticky Bit | berechtigungen-linux |
| 9 | Shell-Scripting Grundlagen | shell-scripting-grundlagen |
| 10 | IHK-Aufgaben Linux | ihk-aufgaben-linux |

#### K27 – Virtualisierung & Container
Kurs-Slug: virtualisierung-container
Rahmenplan: C1b, C1c | Zielgruppe: FISI
Querverweise: K28 (Cloud), K26 (Linux)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Was ist Virtualisierung? | was-ist-virtualisierung |
| 2 | Hypervisor Typ 1 vs. Typ 2 | hypervisor-typ-1-typ-2 |
| 3 | VMware vSphere / ESXi | vmware-vsphere-esxi |
| 4 | Microsoft Hyper-V | microsoft-hyper-v |
| 5 | KVM unter Linux | kvm-linux |
| 6 | VM-Snapshots, Clones, Templates | vm-snapshots-clones |
| 7 | Ressourcenzuweisung in VMs | ressourcenzuweisung-vms |
| 8 | Container vs. VM: Docker-Grundlagen | container-vs-vm-docker |
| 9 | Hochverfügbarkeit: vMotion, Live Migration | hochverfuegbarkeit-vmotion |
| 10 | IHK-Aufgaben Virtualisierung | ihk-aufgaben-virtualisierung |

#### K28 – Cloud Computing
Kurs-Slug: cloud-computing
Rahmenplan: A3c, C1c | Zielgruppe: beide
Querverweise: K27 (Virtualisierung), K05 (DSGVO), K06 (IT-Recht)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Cloud-Grundbegriffe: IaaS, PaaS, SaaS | cloud-grundbegriffe |
| 2 | Public, Private, Hybrid, Multi-Cloud | cloud-modelle |
| 3 | AWS, Azure, Google Cloud im Vergleich | cloud-anbieter-vergleich |
| 4 | Cloud-Preismodelle | cloud-preismodelle |
| 5 | Skalierbarkeit: horizontal vs. vertikal | cloud-skalierbarkeit |
| 6 | Shared Responsibility Model | shared-responsibility-model |
| 7 | Cloud-Migration: Lift & Shift, Refactor | cloud-migration-strategien |
| 8 | SLA in der Cloud | cloud-sla |
| 9 | DSGVO und Cloud | dsgvo-und-cloud |
| 10 | IHK-Aufgaben Cloud | ihk-aufgaben-cloud |

---

### THEMENBEREICH 6: Datenbanken

#### K29 – Relationale Datenbanken & ER-Modell
Kurs-Slug: relationale-datenbanken-er-modell
Rahmenplan: A4e, A9b | Zielgruppe: beide
Querverweise: K30 (SQL), K31 (Transaktionen)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Was ist eine Datenbank? DBMS, Schema, Instanz | was-ist-eine-datenbank |
| 2 | ERM: Entitäten, Attribute, Beziehungen | entity-relationship-modell |
| 3 | ER-Diagramm: Chen und Krähenfußnotation | er-diagramm-notation |
| 4 | Kardinalitäten: 1:1, 1:N, M:N | kardinalitaeten |
| 5 | Vom ER-Modell zum Datenbankschema | er-modell-zu-schema |
| 6 | Normalisierung: 1. Normalform | erste-normalform |
| 7 | Normalisierung: 2. und 3. Normalform | zweite-dritte-normalform |
| 8 | Denormalisierung | denormalisierung |
| 9 | Datenbanktypen: relational, dokumentenorientiert, Key-Value | datenbanktypen |
| 10 | IHK-Aufgaben ER-Modell & Normalisierung | ihk-aufgaben-er-modell |

#### K30 – SQL – Von Grundlagen bis komplexe Abfragen
Kurs-Slug: sql-grundlagen-bis-komplex
Rahmenplan: A4e, B1g | Zielgruppe: beide
Querverweise: K29 (ER-Modell), K31 (Transaktionen)

| # | Lektion | Slug |
|---|---------|------|
| 1 | SQL-Grundstruktur: DDL, DML, DQL, DCL | sql-grundstruktur |
| 2 | CREATE TABLE, Datentypen, Constraints | create-table |
| 3 | INSERT, UPDATE, DELETE | insert-update-delete |
| 4 | SELECT: WHERE, ORDER BY, LIMIT | select-grundabfragen |
| 5 | Aggregatfunktionen und GROUP BY | aggregatfunktionen-group-by |
| 6 | JOINs: INNER, LEFT, RIGHT, FULL OUTER | sql-joins |
| 7 | Unterabfragen (Subqueries) | subqueries |
| 8 | Views erstellen und nutzen | sql-views |
| 9 | Stored Procedures und Trigger | stored-procedures-trigger |
| 10 | IHK-SQL-Aufgaben mit Musterlösungen | ihk-aufgaben-sql |

#### K31 – Datenintegrität & Transaktionen
Kurs-Slug: datenbankintegritaet-transaktionen
Rahmenplan: B2b, A4e | Zielgruppe: beide
Querverweise: K29 (ER-Modell), K30 (SQL)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Integritätstypen | integritaetstypen |
| 2 | Primary Key, Foreign Key, Constraints | primary-key-foreign-key |
| 3 | Referenzielle Integrität: ON DELETE, ON UPDATE | referenzielle-integritaet |
| 4 | Was sind Transaktionen? | was-sind-transaktionen |
| 5 | ACID-Eigenschaften | acid-eigenschaften |
| 6 | Transaktions-Isolation | transaktions-isolation |
| 7 | COMMIT und ROLLBACK | commit-rollback |
| 8 | Deadlocks | deadlocks |
| 9 | Checksummen und Hashing | checksummen-hashing |
| 10 | IHK-Aufgaben Datenintegrität | ihk-aufgaben-datenbankintegritaet |

#### K32 – NoSQL – MongoDB, Redis, Grundlagen (NEU)
Kurs-Slug: nosql-mongodb-redis
Rahmenplan: A4e | Zielgruppe: FIAE
Querverweise: K29 (ER-Modell), K30 (SQL)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Warum NoSQL? Grenzen relationaler DBs | warum-nosql |
| 2 | NoSQL-Typen: Dokument, Key-Value, Column, Graph | nosql-typen |
| 3 | CAP-Theorem | cap-theorem |
| 4 | MongoDB: Grundkonzepte (Collections, Documents) | mongodb-grundkonzepte |
| 5 | MongoDB CRUD-Operationen | mongodb-crud |
| 6 | MongoDB Aggregation Pipeline | mongodb-aggregation |
| 7 | Redis: Key-Value-Store in der Praxis | redis-grundlagen |
| 8 | Redis-Anwendungsfälle: Cache, Session, Pub/Sub | redis-anwendungsfaelle |
| 9 | Wann SQL, wann NoSQL? Entscheidungshilfe | sql-vs-nosql-entscheidung |
| 10 | IHK-Aufgaben NoSQL | ihk-aufgaben-nosql |

---

### THEMENBEREICH 7: Programmierung & Softwareentwicklung

#### K33 – Algorithmen & Datenstrukturen
Kurs-Slug: algorithmen-datenstrukturen
Rahmenplan: A4d | Zielgruppe: beide
Querverweise: K34 (OOP), K37 (Softwarearchitektur)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Was ist ein Algorithmus? | was-ist-ein-algorithmus |
| 2 | Struktogramm (Nassi-Shneidermann) | struktogramm |
| 3 | Pseudocode schreiben | pseudocode |
| 4 | Kontrollstrukturen | kontrollstrukturen |
| 5 | Rekursion verstehen | rekursion |
| 6 | Suchen: linear vs. binär | suchen-algorithmen |
| 7 | Sortieren: Bubble, Selection, Insertion Sort | sortier-algorithmen |
| 8 | O-Notation: Zeitkomplexität | o-notation-zeitkomplexitaet |
| 9 | Datenstrukturen: Array, Liste, Stack, Queue, Baum | datenstrukturen |
| 10 | IHK-Algorithmik-Aufgaben | ihk-aufgaben-algorithmen |

#### K34 – Objektorientierte Programmierung (OOP)
Kurs-Slug: objektorientierte-programmierung
Rahmenplan: A4b, B1b | Zielgruppe: FIAE
Querverweise: K33 (Algorithmen), K35 (Design Patterns), K37 (Softwarearchitektur)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Prozedural vs. objektorientiert | prozedural-vs-oop |
| 2 | Klassen und Objekte | klassen-objekte |
| 3 | Attribute, Methoden, Konstruktor | attribute-methoden-konstruktor |
| 4 | Kapselung | kapselung |
| 5 | Vererbung | vererbung |
| 6 | Polymorphismus | polymorphismus |
| 7 | Abstrakte Klassen und Interfaces | abstrakte-klassen-interfaces |
| 8 | UML-Klassendiagramm | uml-klassendiagramm |
| 9 | SOLID-Prinzipien | solid-prinzipien |
| 10 | IHK-Aufgaben OOP | ihk-aufgaben-oop |

#### K35 – Entwurfsmuster (Design Patterns)
Kurs-Slug: entwurfsmuster-design-patterns
Rahmenplan: B1b | Zielgruppe: FIAE
Querverweise: K34 (OOP), K37 (Softwarearchitektur)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Warum Entwurfsmuster? | warum-entwurfsmuster |
| 2 | Singleton | singleton-muster |
| 3 | Factory | factory-muster |
| 4 | Observer | observer-muster |
| 5 | Strategy | strategy-muster |
| 6 | Decorator | decorator-muster |
| 7 | MVC – Model-View-Controller | mvc-muster |
| 8 | Repository | repository-muster |
| 9 | Muster in Prüfungsaufgaben erkennen | muster-in-pruefungsaufgaben |
| 10 | IHK-Aufgaben Entwurfsmuster | ihk-aufgaben-entwurfsmuster |

#### K36 – Versionsverwaltung mit Git
Kurs-Slug: git-versionsverwaltung
Rahmenplan: B2d | Zielgruppe: FIAE
Querverweise: K37 (Softwarearchitektur), K38 (Automatisierung/CI/CD)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Warum Versionsverwaltung? | warum-versionsverwaltung |
| 2 | Git-Grundbegriffe | git-grundbegriffe |
| 3 | Grundlegende Befehle | git-grundlegende-befehle |
| 4 | Remotes: push, pull, fetch | git-remotes |
| 5 | Branching | git-branching |
| 6 | Merge vs. Rebase | merge-vs-rebase |
| 7 | Konflikte lösen | git-konflikte |
| 8 | Git-Workflows | git-workflows |
| 9 | Pull Requests und Code Reviews | pull-requests-code-reviews |
| 10 | IHK-Aufgaben Git | ihk-aufgaben-git |

#### K37 – Testen & Testmanagement
Kurs-Slug: testen-testmanagement
Rahmenplan: B2c, B2e, C1e | Zielgruppe: beide
Querverweise: K03 (QM), K34 (OOP), K37 (Softwarearchitektur)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Warum testen? Fehlerkosten, V-Modell | warum-testen |
| 2 | Teststufen | teststufen |
| 3 | Black-Box-Test: Äquivalenzklassen | black-box-test |
| 4 | White-Box-Test: Zweig- und Pfadüberdeckung | white-box-test |
| 5 | TDD: Red-Green-Refactor | tdd-red-green-refactor |
| 6 | Unit-Tests schreiben | unit-tests-schreiben |
| 7 | Mocking und Test-Doubles | mocking-test-doubles |
| 8 | Testplan und Testprotokoll | testplan-testprotokoll |
| 9 | Bug-Tracking und Fehlermanagement | bug-tracking |
| 10 | IHK-Aufgaben Testen | ihk-aufgaben-testen |

#### K38 – Softwarearchitektur & Systemmodellierung
Kurs-Slug: softwarearchitektur-systemmodellierung
Rahmenplan: A10a, B1a, B1b, B1d | Zielgruppe: FIAE
Querverweise: K34 (OOP), K35 (Design Patterns), K39 (API-Entwicklung)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Anforderungen: funktional vs. nicht-funktional | anforderungen-erheben |
| 2 | Use-Case-Diagramm | use-case-diagramm |
| 3 | Aktivitätsdiagramm | aktivitaetsdiagramm |
| 4 | Sequenzdiagramm | sequenzdiagramm |
| 5 | Schichtenarchitektur (3-Tier) | schichtenarchitektur |
| 6 | Microservices vs. Monolith | microservices-vs-monolith |
| 7 | REST-APIs: Grundprinzipien | rest-apis-grundprinzipien |
| 8 | REST-API dokumentieren (OpenAPI/Swagger) | openapi-swagger |
| 9 | Datenaustausch: JSON, XML, CSV | json-xml-csv |
| 10 | IHK-Aufgaben Softwarearchitektur | ihk-aufgaben-softwarearchitektur |

#### K39 – API-Entwicklung & REST vertieft (NEU)
Kurs-Slug: api-entwicklung-rest
Rahmenplan: B1f | Zielgruppe: FIAE
Querverweise: K38 (Softwarearchitektur), K11 (Secure Coding)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Was ist eine API? REST vs. SOAP vs. GraphQL | was-ist-eine-api |
| 2 | HTTP-Methoden und Statuscodes vertieft | http-methoden-statuscodes-vertieft |
| 3 | RESTful API designen: Ressourcen und Endpunkte | restful-api-design |
| 4 | Authentifizierung in APIs: API-Key, Basic Auth | api-authentifizierung |
| 5 | JWT – JSON Web Tokens | jwt-json-web-tokens |
| 6 | OAuth2 und OpenID Connect | oauth2-openid-connect |
| 7 | API-Versionierung | api-versionierung |
| 8 | Rate Limiting und Throttling | api-rate-limiting |
| 9 | API-Testing: Postman, curl | api-testing-postman |
| 10 | IHK-Aufgaben API | ihk-aufgaben-api |

#### K40 – Automatisierung & Scripting
Kurs-Slug: automatisierung-scripting
Rahmenplan: A10c, C1b | Zielgruppe: beide
Querverweise: K26 (Linux), K23 (Windows Server), K36 (Git)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Shell-Scripting Grundlagen (Bash) | bash-scripting-grundlagen |
| 2 | Schleifen und Funktionen in Bash | bash-schleifen-funktionen |
| 3 | Cronjobs unter Linux | cronjobs-linux |
| 4 | PowerShell-Grundlagen | powershell-grundlagen |
| 5 | PowerShell: Dateisystem und Dienste | powershell-dateisystem-dienste |
| 6 | Task Scheduler Windows | task-scheduler-windows |
| 7 | Python für Automatisierung | python-automatisierung |
| 8 | CI/CD: Was ist eine Pipeline? | cicd-pipeline-grundlagen |
| 9 | Ansible Grundlagen (IaC) | ansible-grundlagen |
| 10 | IHK-Aufgaben Automatisierung | ihk-aufgaben-automatisierung |

---

### THEMENBEREICH 8: Storage, Backup & Hochverfügbarkeit

#### K41 – RAID & Speichertechnologien
Kurs-Slug: raid-speichertechnologien
Rahmenplan: A8c, C3e, A9b | Zielgruppe: FISI
Querverweise: K42 (Backup), K43 (Hochverfügbarkeit)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Speichertypen: HDD, SSD, NVMe | speichertypen |
| 2 | Speicheranbindung: DAS, NAS, SAN | speicheranbindung |
| 3 | RAID-Grundprinzip | raid-grundprinzip |
| 4 | RAID 0: Striping | raid-0-striping |
| 5 | RAID 1: Mirroring | raid-1-mirroring |
| 6 | RAID 5: Striping mit Parität | raid-5-paritaet |
| 7 | RAID 6: doppelte Parität | raid-6-doppelte-paritaet |
| 8 | RAID 10 | raid-10 |
| 9 | Software-RAID vs. Hardware-RAID | software-raid-vs-hardware-raid |
| 10 | IHK-Aufgaben RAID & Storage | ihk-aufgaben-raid |

#### K42 – Backup-Strategien & Datensicherung
Kurs-Slug: backup-strategien
Rahmenplan: C3e, C3f | Zielgruppe: FISI
Querverweise: K41 (RAID), K43 (Hochverfügbarkeit)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Warum Backups scheitern | warum-backups-scheitern |
| 2 | Vollsicherung, differenziell, inkrementell | backup-arten |
| 3 | GFS-Rotation | gfs-rotation |
| 4 | Backup-Medien | backup-medien |
| 5 | Die 3-2-1-Regel | 3-2-1-regel |
| 6 | RTO und RPO | rto-rpo |
| 7 | Datenbankbackup | datenbankbackup |
| 8 | Backup testen: Wiederherstellungstest | backup-testen |
| 9 | Datenlöschung und sichere Entsorgung | datenloeSchung-entsorgung |
| 10 | IHK-Aufgaben Backup | ihk-aufgaben-backup |

#### K43 – Hochverfügbarkeit & Disaster Recovery
Kurs-Slug: hochverfuegbarkeit-disaster-recovery
Rahmenplan: A8c, C3f | Zielgruppe: FISI
Querverweise: K41 (RAID), K42 (Backup), K27 (Virtualisierung)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Verfügbarkeit berechnen | verfuegbarkeit-berechnen |
| 2 | MTBF und MTTR | mtbf-mttr |
| 3 | Single Point of Failure | single-point-of-failure |
| 4 | Load Balancing | load-balancing |
| 5 | Clustering: Active-Active vs. Active-Passive | clustering |
| 6 | Failover: automatisch und manuell | failover |
| 7 | Disaster-Recovery-Plan | disaster-recovery-plan |
| 8 | Business Continuity Plan | business-continuity-plan |
| 9 | Recovery-Tests | recovery-tests |
| 10 | IHK-Aufgaben Hochverfügbarkeit | ihk-aufgaben-hochverfuegbarkeit |

---

### THEMENBEREICH 9: Monitoring, Betrieb & Support

#### K44 – Netzwerk- & Systemmonitoring
Kurs-Slug: netzwerk-systemmonitoring
Rahmenplan: C3g, C3h, A8d | Zielgruppe: FISI
Querverweise: K22 (Troubleshooting), K45 (ITIL), K46 (Patch-Management)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Monitoring-Konzept | monitoring-konzept |
| 2 | SNMP: Protokoll, MIB, Traps | snmp-monitoring |
| 3 | Syslog | syslog |
| 4 | Nagios / Icinga | nagios-icinga |
| 5 | Zabbix | zabbix |
| 6 | Grafana & Prometheus | grafana-prometheus |
| 7 | Schwellenwerte und Alerting | schwellenwerte-alerting |
| 8 | Kapazitätsplanung | kapazitaetsplanung |
| 9 | Log-Analyse: Eventlog und journald | log-analyse |
| 10 | IHK-Aufgaben Monitoring | ihk-aufgaben-monitoring |

#### K45 – Incident, Problem & Change Management (ITIL)
Kurs-Slug: itil-incident-problem-change
Rahmenplan: A8e, C3i | Zielgruppe: FISI
Querverweise: K44 (Monitoring), K46 (Patch-Management)

| # | Lektion | Slug |
|---|---------|------|
| 1 | ITIL-Grundkonzepte | itil-grundkonzepte |
| 2 | Service Desk | service-desk |
| 3 | Incident Management | incident-management |
| 4 | Problem Management | problem-management |
| 5 | Change Management | change-management |
| 6 | Ticket-Priorisierung | ticket-priorisierung |
| 7 | SLA im Service-Kontext | sla-service-kontext |
| 8 | 1st, 2nd, 3rd Level Support | level-support |
| 9 | Knowledge Base | knowledge-base |
| 10 | IHK-Aufgaben ITIL | ihk-aufgaben-itil |

#### K46 – Patch- & Update-Management
Kurs-Slug: patch-update-management
Rahmenplan: C3d, A8d | Zielgruppe: FISI
Querverweise: K07 (IT-Sicherheit), K44 (Monitoring), K45 (ITIL)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Patch-Typen | patch-typen |
| 2 | Patch-Management-Prozess | patch-management-prozess |
| 3 | CVE und CVSS | cve-cvss-patch |
| 4 | WSUS | wsus-patch-management |
| 5 | Linux: apt/yum zentral | linux-patch-management |
| 6 | Test- vs. Produktivumgebung | test-vs-produktivumgebung |
| 7 | Patch-Dokumentation | patch-dokumentation |
| 8 | Rollback-Strategie | patch-rollback |
| 9 | Patch-Compliance | patch-compliance |
| 10 | IHK-Aufgaben Patch-Management | ihk-aufgaben-patch-management |

#### K47 – IT-Dokumentation (NEU)
Kurs-Slug: it-dokumentation
Rahmenplan: A8f | Zielgruppe: beide
Querverweise: K01 (PM), K44 (Monitoring), K21 (Netzwerktopologien)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Warum Dokumentation? Arten und Zwecke | warum-it-dokumentation |
| 2 | Betriebshandbuch erstellen | betriebshandbuch |
| 3 | Netzwerkdokumentation | netzwerkdokumentation |
| 4 | Server- und Systemdokumentation | server-systemdokumentation |
| 5 | Prozessdokumentation und SOPs | prozessdokumentation-sop |
| 6 | Ticket-Dokumentation und Wissensmanagement | ticket-dokumentation |
| 7 | Übergabeprotokolle und Abnahmedokumentation | uebergabeprotokoll |
| 8 | Dokumentation mit Wiki-Systemen | wiki-systeme |
| 9 | Versionierung von Dokumenten | dokumenten-versionierung |
| 10 | IHK-Aufgaben IT-Dokumentation | ihk-aufgaben-it-dokumentation |

---

### THEMENBEREICH 10: Kundenkommunikation & Betriebswirtschaft

#### K48 – Kundenkommunikation & Beratungsgespräch
Kurs-Slug: kundenkommunikation-beratung
Rahmenplan: A2c, A2f, A7d | Zielgruppe: beide
Querverweise: K01 (PM), K49 (IT-Trends)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Sender-Empfänger-Modell | sender-empfaenger-modell |
| 2 | 4-Ohren-Modell nach Schulz von Thun | vier-ohren-modell |
| 3 | Aktives Zuhören und Fragetechniken | aktives-zuhoeren |
| 4 | Beratungsgespräch strukturieren | beratungsgespraech-struktur |
| 5 | Einwandbehandlung | einwandbehandlung |
| 6 | Beschwerdemanagement | beschwerdemanagement |
| 7 | Zielgruppengerechte Kommunikation | zielgruppengerechte-kommunikation |
| 8 | Präsentationstechniken | praesentationstechniken |
| 9 | Fachbegriffe DE ↔ EN | fachbegriffe-glossar |
| 10 | IHK-Aufgaben Kundenkommunikation | ihk-aufgaben-kundenkommunikation |

#### K49 – IT-Trends & technologischer Wandel
Kurs-Slug: it-trends-technologischer-wandel
Rahmenplan: A3c, A3d | Zielgruppe: beide
Querverweise: K28 (Cloud), K27 (Virtualisierung)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Digitalisierung in Unternehmen | digitalisierung-unternehmen |
| 2 | Cloud Computing als Megatrend | cloud-als-megatrend |
| 3 | KI und Machine Learning | ki-machine-learning |
| 4 | Internet of Things (IoT) | internet-of-things |
| 5 | Edge Computing und 5G | edge-computing-5g |
| 6 | Blockchain | blockchain |
| 7 | Gesellschaftliche Auswirkungen der Digitalisierung | gesellschaftliche-digitalisierung |
| 8 | Green IT und Nachhaltigkeit | green-it-nachhaltigkeit |
| 9 | IT-Sicherheit als Megatrend | it-sicherheit-megatrend |
| 10 | IHK-Aufgaben IT-Trends | ihk-aufgaben-it-trends |

#### K50 – Projektdokumentation & IHK-Abschlussbericht (NEU)
Kurs-Slug: projektdokumentation-ihk-bericht
Rahmenplan: A1a, A1b, A1c | Zielgruppe: beide
Querverweise: K01 (PM), K47 (IT-Dokumentation), K51/K52 (Prüfungsvorbereitung)

| # | Lektion | Slug |
|---|---------|------|
| 1 | Was ist die IHK-Projektdokumentation? Anforderungen | ihk-projektdoku-anforderungen |
| 2 | Projektantrag stellen und genehmigen lassen | projektantrag |
| 3 | Aufbau der Projektdokumentation | aufbau-projektdokumentation |
| 4 | Ist-Analyse und Soll-Konzept | ist-analyse-soll-konzept |
| 5 | Zeitplanung und Abweichungen dokumentieren | zeitplanung-abweichungen |
| 6 | Umsetzung beschreiben: Technische Dokumentation | umsetzung-technische-dokumentation |
| 7 | Testbericht und Qualitätssicherung | testbericht-qualitaetssicherung |
| 8 | Fazit, Ausblick und Anhänge | fazit-ausblick-anhaenge |
| 9 | Häufige Fehler und wie man sie vermeidet | haeufige-fehler-projektdoku |
| 10 | Beispiel-Projektdokumentation (kommentiert) | beispiel-projektdokumentation |

---

### THEMENBEREICH 11: Ausbildung, Recht & Betrieb (WiSo)

#### K51 – Ausbildungs- & Arbeitsrecht
Kurs-Slug: ausbildungs-arbeitsrecht
Rahmenplan: F1a, F1b, F1c | Zielgruppe: beide

| # | Lektion | Slug |
|---|---------|------|
| 1 | BBiG: Ausbildungsvertrag | bbig-ausbildungsvertrag |
| 2 | Probezeit, Kündigung | probezeit-kuendigung |
| 3 | Arbeitszeitgesetz (ArbZG) | arbeitszeitgesetz |
| 4 | Jugendarbeitsschutzgesetz (JArbSchG) | jugendarbeitsschutz |
| 5 | Bundesurlaubsgesetz (BUrlG) | bundesurlaubsgesetz |
| 6 | Kündigungsschutzgesetz (KSchG) | kuendigungsschutzgesetz |
| 7 | Mutterschutz und Elternzeit | mutterschutz-elternzeit |
| 8 | Tarifverträge | tarifvertraege |
| 9 | Betriebsrat und Mitbestimmung | betriebsrat-mitbestimmung |
| 10 | IHK-Aufgaben Arbeitsrecht | ihk-aufgaben-arbeitsrecht |

#### K52 – Gehalt & Sozialversicherung
Kurs-Slug: gehalt-sozialversicherung
Rahmenplan: F1d | Zielgruppe: beide

| # | Lektion | Slug |
|---|---------|------|
| 1 | Brutto und Netto | brutto-netto |
| 2 | Die 5 Säulen der Sozialversicherung | sozialversicherung-saeulen |
| 3 | Beitragssätze und BBG | beitragssaetze-bbg |
| 4 | Lohnsteuer: Steuerklassen, Freibeträge | lohnsteuer |
| 5 | Kirchensteuer und Solidaritätszuschlag | kirchensteuer-soli |
| 6 | Lohnabrechnung lesen | lohnabrechnung-lesen |
| 7 | VL und BAV | vl-bav |
| 8 | Tarifgehalt, Mindestlohn, übertariflich | tarifgehalt-mindestlohn |
| 9 | Gehaltsverhandlung | gehaltsverhandlung |
| 10 | IHK-Aufgaben Entgeltabrechnung | ihk-aufgaben-entgelt |

#### K53 – Unternehmen & Organisationsformen
Kurs-Slug: unternehmen-organisationsformen
Rahmenplan: F2a, F2b, F2c | Zielgruppe: beide

| # | Lektion | Slug |
|---|---------|------|
| 1 | Rechtsformen: GmbH, AG, GbR, KG | rechtsformen |
| 2 | Unterschiede: Haftung, Kapital, Aufwand | rechtsformen-vergleich |
| 3 | Organigramm und Aufbauorganisation | organigramm |
| 4 | Liniensysteme: Einlinien, Mehrlinien, Stab | liniensysteme |
| 5 | Ablauforganisation und Prozessoptimierung | ablauforganisation |
| 6 | Unternehmensführung: Ziele, Leitbild | unternehmensfuehrung |
| 7 | Betriebsverfassungsorgane | betriebsverfassungsorgane |
| 8 | Gewerkschaften und Arbeitgeberverbände | gewerkschaften-arbeitgeber |
| 9 | Tarifverhandlungen und Arbeitskampf | tarifverhandlungen-arbeitskampf |
| 10 | IHK-Aufgaben Unternehmensformen | ihk-aufgaben-unternehmensformen |

#### K54 – Arbeitsschutz, Brandschutz & Umweltschutz
Kurs-Slug: arbeitsschutz-brandschutz-umweltschutz
Rahmenplan: F3a–F4d | Zielgruppe: beide

| # | Lektion | Slug |
|---|---------|------|
| 1 | ArbSchG und ASiG Grundlagen | arbschg-asig |
| 2 | Gefährdungsbeurteilung | gefaehrdungsbeurteilung |
| 3 | Ergonomie am IT-Arbeitsplatz | ergonomie-it-arbeitsplatz |
| 4 | Elektrische Gefährdungen: DGUV Vorschrift 3 | dguv-vorschrift-3 |
| 5 | Unfallmeldung und Ersthelfer | unfallmeldung-ersthelfer |
| 6 | Brandklassen und Löschmittel | brandklassen-loeschmittel |
| 7 | Brandschutzordnung | brandschutzordnung |
| 8 | ElektroG und IT-Entsorgung | elektrog-it-entsorgung |
| 9 | Green IT | green-it |
| 10 | IHK-Aufgaben Arbeitsschutz | ihk-aufgaben-arbeitsschutz |

---

### THEMENBEREICH 12: Prüfungsvorbereitung (NEU)

#### K55 – AP Teil 1 – Ganzheitliche Aufgabe Vorbereitung
Kurs-Slug: ap-teil-1-vorbereitung
Rahmenplan: alle | Zielgruppe: beide

| # | Lektion | Slug |
|---|---------|------|
| 1 | Aufbau und Format AP Teil 1 | format-ap-teil-1 |
| 2 | Typische Themengebiete und Schwerpunkte | themengebiete-ap-teil-1 |
| 3 | Zeitmanagement in der Prüfung | zeitmanagement-pruefung |
| 4 | Multiple-Choice-Strategie | multiple-choice-strategie |
| 5 | Netzwerk-Aufgaben lösen | netzwerk-aufgaben-ap1 |
| 6 | IT-Sicherheit in AP1-Aufgaben | it-sicherheit-ap1 |
| 7 | BWL / WiSo in AP1-Aufgaben | bwl-wiso-ap1 |
| 8 | Prüfungssimulation 1 | pruefungssimulation-1 |
| 9 | Prüfungssimulation 2 | pruefungssimulation-2 |
| 10 | Häufige Fehler und letzte Tipps | haeufige-fehler-ap1 |

#### K56 – AP Teil 2 – Situationsaufgaben FISI
Kurs-Slug: ap-teil-2-fisi
Rahmenplan: alle C-Punkte | Zielgruppe: FISI

| # | Lektion | Slug |
|---|---------|------|
| 1 | Format AP Teil 2 FISI | format-ap-teil-2-fisi |
| 2 | Situationsaufgabe: Netzwerkplanung | situationsaufgabe-netzwerkplanung |
| 3 | Situationsaufgabe: Server-Installation | situationsaufgabe-server |
| 4 | Situationsaufgabe: IT-Sicherheitskonzept | situationsaufgabe-it-sicherheit |
| 5 | Situationsaufgabe: Backup & Recovery | situationsaufgabe-backup |
| 6 | Situationsaufgabe: VPN & Remote-Access | situationsaufgabe-vpn |
| 7 | Situationsaufgabe: Monitoring & ITIL | situationsaufgabe-monitoring |
| 8 | Fachgespräch vorbereiten | fachgespraech-vorbereitung-fisi |
| 9 | Prüfungssimulation FISI Teil 2 | pruefungssimulation-fisi |
| 10 | Bewertungskriterien verstehen | bewertungskriterien-fisi |

#### K57 – AP Teil 2 – Situationsaufgaben FIAE
Kurs-Slug: ap-teil-2-fiae
Rahmenplan: alle B-Punkte | Zielgruppe: FIAE

| # | Lektion | Slug |
|---|---------|------|
| 1 | Format AP Teil 2 FIAE | format-ap-teil-2-fiae |
| 2 | Situationsaufgabe: Datenbankentwicklung | situationsaufgabe-datenbank |
| 3 | Situationsaufgabe: OOP-Implementierung | situationsaufgabe-oop |
| 4 | Situationsaufgabe: API-Design | situationsaufgabe-api |
| 5 | Situationsaufgabe: Testkonzept | situationsaufgabe-test |
| 6 | Situationsaufgabe: Software-Architektur | situationsaufgabe-architektur |
| 7 | Situationsaufgabe: Secure Coding | situationsaufgabe-secure-coding |
| 8 | Fachgespräch vorbereiten | fachgespraech-vorbereitung-fiae |
| 9 | Prüfungssimulation FIAE Teil 2 | pruefungssimulation-fiae |
| 10 | Bewertungskriterien verstehen | bewertungskriterien-fiae |

---

## STATISTIK V2

| Themenbereich | Kurse V1 | Kurse V2 (neu) |
|---|---|---|
| 1 – Projektmanagement | 4 | 4 |
| 2 – IT-Recht & Datenschutz | 2 | 2 |
| 3 – IT-Sicherheit | 5 | 6 (+Pentest) |
| 4 – Netzwerke | 8 | 10 (+IPv6, +Troubleshooting) |
| 5 – Server & Virtualisierung | 4 | 6 (+AD vertieft, +PKI) |
| 6 – Datenbanken | 3 | 4 (+NoSQL) |
| 7 – Programmierung | 7 | 9 (+API, +Regex entfallen – in OOP integ.) |
| 8 – Storage & HA | 3 | 3 |
| 9 – Monitoring & Betrieb | 3 | 4 (+Dokumentation) |
| 10 – Kundenkommunikation | 2 | 3 (+Projektdokumentation) |
| 11 – WiSo & Ausbildung | 4 | 4 |
| 12 – Prüfungsvorbereitung | 0 | 3 (NEU) |
| **Gesamt** | **44** | **58 Kurse** |

Geschätzte Lektionen gesamt: 58 × Ø 10 = **~580 Lektionen**

---

## QUERVERWEISLISTE (wichtigste Verknüpfungen)

VPN (K16) verweist auf:
- K07 IT-Sicherheit Grundlagen (CIA-Triad, MitM)
- K08 Kryptografie (TLS, AES, DH)
- K09 Firewalls (DMZ, Stateful Inspection)
- K13 OSI-Modell (Schicht 3, Kapselung)
- K14 Subnetting (private IPs, NAT, AllowedIPs)
- K25 PKI (Zertifikate im VPN-Verbindungsaufbau)

Kryptografie (K08) verweist auf:
- K07 IT-Sicherheit, K16 VPN, K25 PKI, K11 Secure Coding

IT-Sicherheit (K07) verweist auf:
- K08 Kryptografie, K09 Firewalls, K10 Zugriffsrechte, K16 VPN, K12 Pentest

SQL (K30) verweist auf:
- K29 ER-Modell, K31 Transaktionen, K11 Secure Coding (SQL-Injection)

Active Directory (K10, K23, K24) verweist gegenseitig aufeinander:
- K10 Zugriffsrechte (Grundlagen), K23 Windows Server (Installation), K24 AD vertieft

IHK-Prüfung (K55–K57) verweist auf alle relevanten Fachkurse
