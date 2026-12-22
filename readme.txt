=== Tier-Management - Petfinder ===
Contributors: sque
Tags: pet, animals, shelter, pet-manager, adoption
Requires at least: 6.6
Tested up to: 7.1
Stable tag: 3.7.3
Requires PHP: 7.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show animals and fundraisers from Pet-Manager on a WordPress site.


== Description ==

Petfinder connects a WordPress site to the paid Pet-Manager software. With the Homepage Management module, animal lists are maintained in Pet-Manager and shown on the website. Adopted animals move to the adopted list, and animals that have died move to the memorial list. Shelter management can also publish found animals automatically.

The plugin interface is in German.

= Features =

* Lists for adoptable, adopted, deceased, found, external placement, special needs, emergency, young, senior and sponsor animals
* Combined filters for species and location
* A random selection of animals, for example on the home page
* Shortcode placement on any page or post
* Visitor filters for species, sex, location, category and traits
* Detail view with an image gallery
* Embedded videos
* Illnesses, vaccinations and traits, as configured in Pet-Manager
* Several list layouts
* Contact through the caretaker, a foster home, manual details, an internal form or an external form
* Separate forms for adoption and sponsorship requests
* Support for [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) and any other form generator handling GET variables
* Internal requests can be stored in Pet-Manager
* Each field can be shown or hidden
* Sponsorship need, received sponsorships and a separate sponsor list
* Fundraisers with a wish list and an order window, using the shortcode [kwm-petfinder-fundraiser]
* Column counts for the wish list and the order window, including separate mobile counts
* Choice of service host: KW-Management or Inventive Spirit

The fundraiser shortcode [kwm-petfinder-fundraiser id="1"] can stand alone or on the same page as [kwm-petfinder]. The number is the campaign id in Pet-Manager. Empty shortcode attributes fall back to the saved fundraiser settings. The order button is disabled when an animal has no open items left. In WordPress admin, the fundraiser screens list campaigns, edit the display and show donor email, submission time and message for each item. Those screens are shown only when Aktionen-Management is enabled in Pet-Manager.


== Installation ==

Genaue Installations- und Updateanweisungen finden Sie im [Onlinehandbuch](https://helpcenter.pet-manager.eu/knowledge-base/installation-des-wordpress-plugins/)


== Frequently Asked Questions ==

= Kann ich mit diesem Plugin meine Tiere online verwalten? =

Dieses Plugin nutzt die Daten aus dem [Pet-Manager](https://www.pet-manager.eu/) und kann nicht alleine verwendet werden. Damit Sie dieses Plugin nutzen können, muss zum Pet-Manager das Modul Homepage-Management gebucht werden. Dies ist mit weiteren Kosten verbunden.

= Ist die Nutzung des Plugins kostenlos? =

Für die Nutzung des Plugins ist das Modul Homepage-Management als kostenpflichtige Erweiterung zum Pet-Manager Voraussetzung. Die Nutzung des Plugins selbst ist kostenlos.

= Wo erhalte ich Support? =

Im [Onlinehandbuch](https://helpcenter.pet-manager.eu/knowledge-base/installation-des-wordpress-plugins/) finden Sie viele nützliche Anleitungen und Tipps. Zusätzlich erhält jeder Kunde des Pet-Manager ein Freikontingent und Zugang zum Ticketsystem. Supportanfragen werden innerhalb des vereinbarten Servicelevels bearbeitet.
Ein Support hier auf WordPress.org findet nicht statt!

= Kann ich den Pet-Manager testen? =

Sie können den Pet-manager 30 Tage kostenlos und ohne Verpflichtung testen! Weitere infos finden Sie auf [https://www.pet-manager.eu/](https://www.pet-manager.eu/)

= Wie können Daten an ein externes Formular übergeben werden? =

Bei Einsatz z.B. des Plugins [Contact Form 7](https://de.wordpress.org/plugins/contact-form-7/) können verschiedene Daten automatisch an das Formular übergeben werden. Hierzu gehören neben dem Tiernamen auch die ID, die laufende Nummer, die interne Bezeichnung, die E-Mail des Empfängers und der Aufenthaltsort. Eine genaue Anleitung finden Sie im [Onlinehandbuch](https://helpcenter.pet-manager.eu/knowledge-base/uebergabe-an-contact-form-7/).

= Kann das Aussehen der Listen individuell angepasst werden? =

Neben den eingebauten Konfigurationsmöglichkeiten für die Listen- und der Detailansicht, kann das gesamte Aussehen durch individuelle CSS Anpassungen geändert werden. Eine Anleitung hierzu finden Sie im [Onlinehandbuch](https://helpcenter.pet-manager.eu/knowledge-base/individuelle-gestaltung-der-anzeige/)

== Screenshots ==

1. Anzeige der Listen
2. Konfiguration innerhalb des Pet-Manager
3. Konfiguration im WordPress
4. Shortcode-Generierung
5. Spendenaktion im Frontend
6. Bestellfenster einer Spendenaktion
7. Spendenaktionen im Backend
8. Spenden-Konfiguration mit mobilen Spalten
9. Artikel mit Spender, Zeitpunkt und Nachricht


== Changelog ==

= 3.7.3 =
* Bestellfenster bleibt auf dem iPhone im sichtbaren Bereich und lässt sich scrollen
* Bestellfenster bleibt bedienbar, auch wenn ein Cache-Plugin die Plugin-CSS nicht ausliefert
* Spaltenzahl im Bestellfenster greift auch ohne diese CSS-Datei

= 3.7.2 =
* Bestellfenster der Spendenaktion nutzt auf dem Handy die mobile Spaltenzahl und lässt sich scrollen

= 3.7.1 =
* Menüpunkte für Spendenaktionen erscheinen nur, wenn Aktionen-Management im Pet-Manager aktiv ist

= 3.7.0 =
* Spendenaktionen über den Shortcode [kwm-petfinder-fundraiser]
* Einstellungsseiten für Übersicht, Darstellung und Artikel einer Spendenaktion
* Spaltenzahl für Darstellung und Bestellfenster, jeweils auch mobil
* Bestellt-Button ist gesperrt, wenn keine offenen Artikel mehr vorhanden sind
* Auswahl des Dienstes: KW-Management oder Inventive Spirit
* Autorhinweis: Inventive Spirit (ehemals KW-Management)

= 3.6.3 =
* fix detailansicht nicht aufrufbar

= 3.6.2 =
* security fix

= 3.6.1 =
* wenn filter vorauswahl, nur diese filter anzeigen

= 3.6.0 =
* neues flexibles layout für detailansicht

= 3.5.0 =
* texte können deaktiviert werden
* badges einzeln aktivierbar

= 3.4.0 =
* externes adoptantenformular pro tierart konfigurierbar
* fundtiere in liste verstorben anzeigen
* negativ getestete krankheiten anzeigen wenn konfiguriert

= 3.3.0 =
* zeige auch negative krankheiten in detail ansicht
* zeige fremdvermittlungen auch in verstorben liste, wenn aktiviert

= 3.2.1 =
* fix: klammer wird in bildanzeige angezeigt
* fix: anker beim blättern funktioniert nicht bei erstem seitenwechsel

= 3.2.0 =
* neues feld: preis
* bessere ersichtlichkeit der slideshow in detailansicht

= 3.1.0 =
* beim klick auf ein bild in der slideshow wird diese vergrößert dargestellt
* weitere plattformen zum teilen hinzugefügt (linkedin, pinterest, telegram, email)
* plattformen zum teilen können einzeln aktiviert/deaktiviert werden
* hinweis anzeigen für reservierte tiere
* fix: sucheingabe wir bei bei enter gelöscht

= 3.0.1 =
* fix: keine werte für vorfilterung bei shortcode generator

= 3.0.0 =
* kommunikation zum tiermanagement-server über wordpress
* neues twitter logo
* rankmath opengraph meta tags auf tier detailseite deaktiviert

= 2.10.0 =
* mehr listen sortierbar nach Aufnahmedatum
* mehr texte übersetzbar
* neue option: nach deinstallation alle daten löschen
* liste notfall berücksichtigt option "adoptierte tiere anzeigen"

= 2.9.0 =
* neue liste: tiere mit gedeckten patenschaften

= 2.8.0 =
* option um bei paten den wohnort ein- oder auszublenden
* shortcode option nach krankheiten vorzufiltern
* shortcode option nach vermittlungsjahr vorzufiltern
* fix: fortschrittsbalken bei patenschaften erst bei 100% auf grün setzen
* fix: white screen wenn keine tiere für eine abfrage gefunden

= 2.7.3 =
* mehr feld bezeichnungen konfigurierbar
* label vor daten von kontaktperson anzeigen
* fix: wenn beim link zu einem tier die angegebene seite nicht existiert erscheint "keine ergebnisse gefunden"

= 2.7.2 =
* paten in listenansicht nicht anzeigen
* fix: fehlende nachkommastellen beim patenbedarf

= 2.7.1 =
* listen fremdvermittlung und verstorben können sortiert werden
* fix: horizontale 1-spaltig geht nicht bei horizontaler listenansicht

= 2.7.0 =
* überschrift im anfrageformular entfernt, dafür platzhalter für tiername im begrüßungstext
* a und strong tag im anfrageformular (begrüßungstext und datenschutztext) zulassen

= 2.6.2 =
* filter können nicht einzeln aktiviert werden

= 2.6.1 =
* keine anzeige der detailsseite bei fehlender kontaktauswahl

= 2.6.0 =
* feldname Groesse zu Größe umbenannt
* anfrageart nicht mehr im internen formular anzeigen
* mehrere anfragearten gleichzeitig auswählbar

= 2.5.0 =
* layout: option für 1 spalte hinzugefügt
* paten: blöcke nur anzeigen wenn paten gesucht werden
* fremvermittlungstiere können zusätzlich in den normalen listen angezeigt werden
* vorfilterung der listen unterstützt nun mehrfach auswahl

= 2.4.2 =
* fix: sichtbarkeit einiger blöcke ist nicht einstellbar

= 2.4.1 =
* einstellung um optional in der pategesuch liste voll abgedeckte tiere herauszufiltern
* einstellung um optional auch adoptierte tiere in der patengesuch liste anzeigen zu lassen
* fix: farbe des balkens für monatlichen patenbedarf falsch berechnet
* fix: wenn noch keine patenschaft abgeschlossen wird kein wert angezeigt
* fix: nicht namentlich genannte paten werden nicht mit berechnet
* fix: tiere ohne patenbedarf in der patengesuch liste ausblenden
* fix: tiere mit eingetragenem patenbedarf aber ohne homepage anzeige sollen keinen bedarf anzeigen

= 2.4.0 =
* einspaltiges layout in der listenansicht
* neues feld "status" für tiere
* kontaktmöglichkeit externes formular für patenschaftsanfragen
* konfigurierbares label für patensuche in detail- und listenansicht
* paten mit ort anzeigen und nur wenn zahlung aktiv
* patenbedarf mit aktuellem stand als neuer bereich in der detailansicht anzeigen
* neue liste zum anzeigen aller paten
* neue listenkategorie: tiere mit patengesuch
* bereiche in der detailansicht können beliebig angeordnet werden

= 2.3.1 =
* text für anfrage betreff ist anpassbar
* text für aufenthaltsort ist anpassbar
* fix: sonderzeichen im standardtext für suchergebnis

= 2.3.0 =
* option zum verbergen des kontaktbuttons für nicht eingeloggte user
* konfigurationsmöglichkeit für anzuzeigende felder und bereiche in liste und detailansicht
* es werden weitere parameter an das externe kontaktformular übergeben: id, lfdnr, internenr, tiername, aufenthaltsort, aspemail, betreueremail, psemail, manuellemail
* option um X tiere in einem zufälligen auszug darstellen zu lassen
* in der listenansicht werden beim bild badges für notfall, handicap, senior und junior als sichtbarer hinweis angezeigt
* alle texte sind nun optional mit eigenen werten in den einstellungen überschreibbar (z.b. für übersetzungen oder anpassungen)
* fix: attributszeilen werden in in bestimmten fällen nicht farbig alterniert
* fix: bei der übergabe des tier parameters an das externe kontaktformular wird der wert null übergeben bei nicht definiertem feld
* fix: undefined warnung wegen fehlender globalen variable für yoast seo --> yoast muss nun > 14.0 sein damit die social media bilder automatisch deaktiviert werden können
* fix: irreführendes dropdown label in shortcode einstellungen

= 2.2.0 =
* die pro tier definierbaren videos 2 und 3 werden nun neben dem bisherigen video button angezeigt
* option zum verbergen der laufenden nummer in der listenansicht
* statt der technischen id wird nun die fachlich bezogene laufende nummer in der liste angezeigt
* beim link zum externen kontaktformular werden über den url parameter "tier" informationen übergeben, um ein das externe formular befüllen zu können
* plugin einstellungen sind nun auf unterseiten aufgeteilt für eine bessere übersicht
* fix: einstellung zum verbergen der internen nummer greift nicht bei nur-bild-layout
* fix: schreibfehler im suchfeld platzhalter

= 2.1.1 =
* option zum definieren eines offsets für die automatische scrollposition
* fix: video wird nicht beendet wenn modal geschlossen wird
* fix: bilder in detailansicht auf ios verzerrt

= 2.1.0 =
* Option zum verbergen der internen Bezeichnung in den Listen
* Liste vermittelbar ist global sortierbar nach vermitteltdatum
* Auch Impfungen ohne Datum werden angezeigt

= 2.0.0 =
* verschiedene Listenlayouts sind nun auswählbar (horizontal, vertikal und nur Bild)
* beim Aufrufen der Detailseite wird zum Beginn der Anwendung gesprungen
* neben 2 und 3 Spalten können auch 4 Spalten eingestellt werden
* in der Detailansicht werden die Eigenschaften des Tieres angezeigt
* die Listen vermittelbar und Fundtiere können nun nach Aufnahmedatum aufsteigen oder absteigend sortiert werden
* neue Listen: Handicap, Notfälle, Senioren, Junioren
* anpassung der angezeigte Informationen in allen Listen
* Video modal hinzugefügt
* fix: nicht zur App springen beim ersten Laden der Seite
* fix: Bilder in Listenansicht immer voll anzeigen

= 1.1.0 =
* Nach dem Blättern in der Listenansicht automatisch wieder nach oben scrollen
* Neue Liste "Fremdvermittlung"
* Fix: Link zum externen Kontaktformular wird nicht gespeichert

= 1.0.0 =
*Release Datum - 13.06.2019*

== Upgrade Notice ==

= 3.7.3 =
The fundraiser order popup keeps its column count and scrolling when a cache plugin omits the stylesheet.

= 3.7.2 =
The fundraiser order popup uses the mobile column count and can be scrolled on phones.

= 3.7.1 =
Fundraiser admin screens follow the Aktionen-Management switch in Pet-Manager.

= 3.7.0 =
Fundraisers are available. After updating, check which fields and sections are visible.

= 1.0.0 =
Update Pet-Manager to version 3.1.1130 before using this plugin.
