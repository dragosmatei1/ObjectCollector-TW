# ObjectCollector-TW — Documentatie Tehnica

> Aplicatie web pentru colectionari de obiecte | PHP • MySQL • JavaScript • XAMPP

---

## Cuprins

1. [Descrierea proiectului](#1-descrierea-proiectului)
2. [Arhitectura tehnica](#2-arhitectura-tehnica)
3. [Instalare si configurare](#3-instalare-si-configurare)
4. [Baza de date](#4-baza-de-date)
5. [Functionalitati](#5-functionalitati)
6. [API REST](#6-api-rest)
7. [Ghid de utilizare](#7-ghid-de-utilizare)
8. [Componente tehnice](#8-componente-tehnice)

---

## 1. Descrierea proiectului

ObjectCollector-TW este o aplicatie web destinata colectionarilor de obiecte de interes, cum ar fi masini Hot Wheels, marci postale, tricouri de fotbal, monede si bancnote de epoca si altele.

Aplicatia permite utilizatorilor autentificati sa:

- Creeze si sa gestioneze colectii de obiecte
- Adauge obiecte cu detalii complete (imagine, valoare, tara de origine, perioada de utilizare, istoric)
- Filtreze si sa caute obiecte dupa criterii multiple
- Importe si sa exporte date in format CSV
- Exporte inventarul in format PDF
- Acceseze un clasament al celor mai populare categorii disponibil si ca flux RSS

Proiectul a fost dezvoltat ca aplicatie universitara pentru cursul de Tehnologii Web.

---

## 2. Arhitectura tehnica

### 2.1 Stack tehnologic

| Componenta | Tehnologie |
|---|---|
| Backend | PHP 8.x — arhitectura MVC |
| Baza de date | MySQL — acces prin PDO |
| Frontend | HTML, CSS, JavaScript (Fetch API) |
| Autentificare | JWT (JSON Web Token) stocat in cookie |
| Server local | XAMPP (Apache + MySQL + PHP) |
| Export PDF | Libraria FPDF |

### 2.2 Structura folderelor

```
ObjectCollector-TW/
├── public/                  # Fisiere accesibile din browser
│   ├── api.php              # API REST — gestioneaza cererile AJAX
│   ├── index.php            # Dashboard colectii
│   ├── items.php            # Pagina obiecte
│   ├── item_detail.php      # Detalii obiect
│   ├── login.php            # Autentificare
│   ├── register.php         # Inregistrare
│   ├── logout.php           # Deconectare
│   ├── stats.php            # Statistici
│   ├── export.php           # Export CSV/PDF
│   ├── rss.php              # Flux RSS
│   ├── admin.php            # Panou administrator
│   ├── style.css            # Stiluri globale
│   ├── js/                  # Fisiere JavaScript
│   └── uploads/             # Imagini incarcate de utilizatori
├── src/
│   ├── Controllers/         # Primesc request-ul si orchestreaza logica
│   ├── Services/            # Logica de business
│   ├── Repositories/        # Acces direct la baza de date
│   ├── Views/               # Fisiere PHP/HTML pentru interfata
│   └── Models/              # Structuri de date
├── config/
│   └── config.php           # Configurare conexiune BD si constante
├── lib/
│   └── fpdf.php             # Librarie FPDF pentru generare PDF
└── helper/
    └── database.sql         # Schema SQL pentru initializarea BD
```

### 2.3 Fluxul MVC

```
Browser
  └── public/page.php
        └── Controller
              └── Service
                    └── Repository
                          └── MySQL
                    └── Model
              └── View (HTML)
```

1. Browserul face un request catre un fisier din `public/`
2. Fisierul din `public/` instantiaza Controller-ul corespunzator
3. Controller-ul apeleaza Service-ul pentru logica de business
4. Service-ul foloseste Repository-ul pentru interogari SQL
5. Repository-ul returneaza Model-e cu datele
6. Controller-ul paseaza datele catre View pentru randare

---

## 3. Instalare si configurare

### 3.1 Cerinte

- XAMPP cu Apache si MySQL pornite
- PHP 8.x cu extensia GD activata (necesar pentru procesare imagini)
- Browser modern (Chrome, Firefox, Edge)

### 3.2 Activare extensie GD

Extensia GD este necesara pentru conversia imaginilor incarcate in format PNG. Fara ea, upload-ul de imagini nu va functiona.

1. Deschide `C:\xampp\php\php.ini`
2. Cauta linia `;extension=gd`
3. Sterge `;` din fata pentru a decomenta: `extension=gd`
4. Reporneste Apache din XAMPP Control Panel

### 3.3 Pasi de instalare

1. Copiaza proiectul in folderul htdocs al XAMPP:
```
C:\xampp\htdocs\ObjectCollector-TW\
```

2. Deschide phpMyAdmin:
```
http://localhost/phpmyadmin
```

3. Importa schema bazei de date din fisierul:
```
helper/database.sql
```

4. Verifica fisierul de configurare (deja setat pentru XAMPP implicit):
```
config/config.php
```

5. Acceseaza aplicatia la:
```
http://localhost/ObjectCollector-TW/public/login.php
```

### 3.4 Configurare config.php

| Constanta | Valoare implicita | Descriere |
|---|---|---|
| DB_HOST | localhost | Serverul MySQL |
| DB_NAME | collectors_app_db | Numele bazei de date |
| DB_USER | root | Utilizatorul MySQL |
| DB_PASS | (gol) | Parola MySQL (goala implicit in XAMPP) |
| JWT_SECRET | secret_key_tw | Cheia pentru semnarea token-urilor JWT |

---

## 4. Baza de date

### 4.1 Tabela `users`

| Camp | Tip | Descriere |
|---|---|---|
| userId | INT PK AUTO | Identificator unic utilizator |
| username | VARCHAR(50) | Nume de utilizator, unic |
| emailAddress | VARCHAR(100) | Adresa de email, unica |
| passwordHash | VARCHAR(255) | Parola criptata cu bcrypt |
| registrationDate | DATETIME | Data inregistrarii contului |
| role | VARCHAR(20) | Rolul utilizatorului: 'user' sau 'admin' |

### 4.2 Tabela `collections`

| Camp | Tip | Descriere |
|---|---|---|
| collectionId | INT PK AUTO | Identificator unic colectie |
| userId | INT FK | Referinta catre utilizatorul proprietar |
| collectionName | VARCHAR(100) | Numele colectiei |
| collectionDescription | TEXT | Descrierea colectiei |
| isShared | BOOLEAN | Colectia e publica (true) sau privata (false) |
| creationDate | DATETIME | Data crearii colectiei |

### 4.3 Tabela `items`

| Camp | Tip | Descriere |
|---|---|---|
| itemId | INT PK AUTO | Identificator unic obiect |
| collectionId | INT FK | Referinta catre colectia parinte |
| itemName | VARCHAR(150) | Numele obiectului (obligatoriu) |
| itemCategory | VARCHAR(50) | Categoria obiectului (obligatorie) |
| itemImagePath | VARCHAR(255) | Calea relativa catre imaginea PNG |
| marketValue | DECIMAL(10,2) | Valoarea de piata in RON (obligatorie) |
| originCountry | VARCHAR(100) | Tara de origine a obiectului |
| usagePeriod | VARCHAR(100) | Perioada de utilizare (ex: 1990-2000) |
| itemHistory | TEXT | Istoricul obiectului |
| hasOriginalLabel | BOOLEAN | Are eticheta originala (true/false) |
| additionDate | DATETIME | Data adaugarii in colectie |

### 4.4 Indexuri

Urmatoarele indexuri sunt create pentru performanta la filtrare si cautare:

- `index_item_category` pe coloana `itemCategory`
- `index_market_value` pe coloana `marketValue`
- `index_origin_country` pe coloana `originCountry`

---

## 5. Functionalitati

### 5.1 Autentificare

Sistemul de autentificare foloseste JWT (JSON Web Token) stocat intr-un cookie HttpOnly cu durata de 1 ora. Parola este criptata cu bcrypt inainte de stocare.

- **Inregistrare:** `/public/register.php` — username, email, parola
- **Autentificare:** `/public/login.php` — username + parola, genereaza JWT
- **Deconectare:** `/public/logout.php` — sterge cookie-ul JWT

### 5.2 Gestionare colectii

Utilizatorul autentificat poate:

- Crea colectii noi cu nume si descriere
- Sterge colectii (stergerea cascade elimina si obiectele asociate)
- Seta colectia ca publica sau privata
- Pagina afiseaza 5 colectii pe pagina

### 5.3 Gestionare obiecte

Fiecare obiect dintr-o colectie are urmatoarele campuri:

- Nume si categorie (obligatorii)
- Valoare de piata in RON (obligatorie)
- Tara de origine, perioada de utilizare, istoric
- Eticheta originala (da/nu)
- Imagine (JPG, PNG, GIF — convertita automat in PNG la upload)

Imaginile vechi sunt sterse automat de pe disk cand sunt inlocuite sau cand obiectul e sters.

### 5.4 Cautare si filtrare

Pagina de obiecte contine un sidebar cu filtre multiple:

- Dupa denumire (cautare partiala)
- Dupa categorie (cautare partiala)
- Dupa tara de origine (cautare partiala, case-insensitive)
- Dupa perioada de utilizare (cautare partiala)
- Dupa interval de pret (min/max)
- Dupa prezenta etichetei originale

Se afiseaza 16 obiecte pe pagina cu paginare.

### 5.5 Import CSV

Formatul CSV acceptat are urmatoarele coloane in ordine:

```
itemName, itemCategory, marketValue, originCountry, usagePeriod, itemHistory, hasOriginalLabel
```

Prima linie (header) este ignorata automat. Randurile fara nume sunt sarite. Valoarea `hasOriginalLabel` trebuie sa fie `1` (da) sau `0` (nu).

### 5.6 Export CSV

Exporta toate obiectele din colectie intr-un fisier CSV cu toate campurile, inclusiv calea imaginii.

### 5.7 Export PDF

Genereaza un PDF cu toate obiectele din colectie. Fiecare obiect apare ca un bloc cu:

- Imaginea obiectului (daca exista)
- Toate campurile text
- Linie separatoare intre obiecte
- Paginare automata

### 5.8 Flux RSS

Disponibil la `/public/rss.php` — accesibil public, fara autentificare. Returneaza un feed XML cu clasamentul celor mai populare categorii de obiecte dupa numarul de aparitii.

### 5.9 Pagina de Admin

Accesibila doar pentru contul cu username-ul `admin`. Afiseaza statistici globale:

- Total utilizatori inregistrati
- Total colectii create
- Total obiecte in sistem

---

## 6. API REST

Toate cererile API necesita autentificare JWT transmisa prin cookie `auth_token` sau parametrul GET `token`. Raspunsurile sunt in format JSON.

### 6.1 Endpoint-uri

| Action | Metoda | Parametri | Descriere |
|---|---|---|---|
| collections | GET | - | Returneaza lista colectiilor utilizatorului curent cu paginare |
| collections | POST | name, desc | Creeaza o colectie noua |
| collections | DELETE | id | Sterge o colectie si toate obiectele sale |
| items | GET | collectionId, filtre, page | Returneaza obiectele dintr-o colectie cu filtrare si paginare |
| items | POST | campuri obiect + imagine | Adauga un obiect nou in colectie |
| items (toggle_sharing) | POST | collectionId | Schimba statusul public/privat al colectiei |
| import | POST | collectionId, csv_file | Importa obiecte dintr-un fisier CSV |

### 6.2 Coduri de raspuns

| Cod | Semnificatie |
|---|---|
| 200 | Cerere procesata cu succes |
| 201 | Resursa creata cu succes |
| 401 | Neautorizat — token JWT lipsa sau invalid |
| 403 | Acces interzis — utilizatorul nu are permisiuni |
| 404 | Resursa sau endpoint negasit |
| 500 | Eroare interna de server |

---

## 7. Ghid de utilizare

### 7.1 Primul acces

1. Acceseaza `http://localhost/ObjectCollector-TW/public/login.php`
2. Daca nu ai cont, apasa pe link-ul de inregistrare si completeaza username, email si parola
3. Dupa autentificare esti redirectionat catre dashboard-ul principal

### 7.2 Creare colectie

1. Pe dashboard, completeaza numele si descrierea colectiei in formularul din stanga
2. Apasa **Adauga Colectie**
3. Colectia apare in grila din dreapta — apasa **Vezi obiecte** pentru a o accesa

### 7.3 Adaugare obiecte

In pagina colectiei, sidebar-ul din stanga contine formularul de adaugare:

1. Completeaza obligatoriu: Denumire, Categorie, Valoare de piata
2. Optional: Tara, Perioada, Istoric, Eticheta originala, Imagine (JPG/PNG/GIF)
3. Apasa **Salveaza** — obiectul apare in grila

### 7.4 Import obiecte din CSV

1. Pregateste un fisier CSV cu coloanele: `itemName, itemCategory, marketValue, originCountry, usagePeriod, itemHistory, hasOriginalLabel`
2. In sidebar-ul paginii de obiecte, sectiunea **Import CSV**, selecteaza fisierul
3. Apasa **Incarca si Importa**

### 7.5 Export

In partea de jos a sidebar-ului din pagina de obiecte:

- **Export CSV** — descarca un fisier CSV cu toate obiectele
- **Export PDF** — genereaza un PDF cu imaginile si detaliile tuturor obiectelor

---

## 8. Componente tehnice

### 8.1 Controllers

| Controller | Responsabilitate |
|---|---|
| AuthController | Login, register, logout |
| CollectionController | Listare, adaugare, stergere colectii |
| ItemController | Listare, adaugare obiecte, toggle sharing |
| ItemDetailController | Afisare, editare, stergere obiect individual |
| ImportController | Import CSV |
| ExportController | Export CSV si PDF |
| StatsController | Statistici si clasament categorii |
| RssController | Generare flux RSS |
| AdminController | Statistici globale pentru admin |

### 8.2 Services

| Service | Responsabilitate |
|---|---|
| AuthService | Validare credentiale, generare si verificare JWT, hash parola |
| CollectionService | Logica de business pentru colectii |
| ItemService | Logica pentru obiecte: upload imagine, editare, stergere |
| ImportService | Parsare CSV si inserare obiecte in bulk |
| ExportService | Generare CSV si PDF cu FPDF |
| AdminService | Interogari statistice globale |
| JWTService | Generare si decodare token-uri JWT |

### 8.3 JavaScript (public/js/)

| Fisier | Responsabilitate |
|---|---|
| index.js | Incarca colectiile via fetch(), randeaza carduri, gestioneaza adaugarea si stergerea |
| items.js | Incarca obiectele, gestioneaza filtrele, paginarea si toggle sharing |
| item_detail.js | Gestioneaza modul de editare si stergere obiect |
