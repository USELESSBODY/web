# TechPitești — Magazin IT
## Proiect Programare Web | Politehnica București

---

## Instalare în XAMPP

### 1. Copiază proiectul
Pune folderul `techpitesti` în:
```
C:\xampp\htdocs\techpitesti\
```

### 2. Configurează baza de date
1. Pornește **Apache** și **MySQL** din XAMPP Control Panel
2. Deschide **phpMyAdmin**: http://localhost/phpmyadmin
3. Importă fișierul: `sql/setup.sql`
   - Click "Import" → alege fișierul → Go

### 3. Accesează site-ul
- **Site public**: http://localhost/techpitesti/frontend/index.html
- **Admin panel**: http://localhost/techpitesti/frontend/admin/login.php

### 4. Date de autentificare admin
- **Utilizator**: `admin`
- **Parolă**: `admin123`

---

## Structura proiectului

```
techpitesti/
├── backend/
│   ├── classes/           # Modele (Product, Order, Message, Database)
│   ├── factory/           # ModelFactory (Factory Pattern)
│   ├── services/          # ProductService, OrderService, MessageService, AuthService
│   └── *.php              # Endpoint-uri API
├── frontend/
│   ├── css/               # Stylesheet principal + admin
│   ├── js/                # JavaScript client
│   ├── admin/             # Paginile panelului de admin (PHP)
│   ├── index.html         # Pagina principală
│   ├── products.html      # Catalog produse cu căutare și filtrare
│   ├── contact.html       # Formular contact
│   └── ticket.html        # Confirmare comandă
├── sql/
│   └── setup.sql          # SQL pentru crearea bazei de date
├── images/                # Imagini (gol - se pot adăuga)
├── info.txt               # Informații magazin (fișier text)
└── README.md              # Acest fișier
```

## Design Patterns folosite

| Pattern   | Fișier                          | Rol                                              |
|-----------|----------------------------------|--------------------------------------------------|
| Singleton | `backend/classes/Database.php`   | O singură conexiune la BD în toată aplicația     |
| Factory   | `backend/factory/ModelFactory.php` | Creează obiecte Product/Order/Message din date BD |
| Service   | `backend/services/*.php`         | Separă logica de business de controller/view     |

## Funcționalități

### Public
- **Pagina principală** cu produse în evidență și informații despre magazin
- **Catalog produse** cu căutare live + filtrare pe categorii
- **Checkout** cu formular de comandă (modal)
- **Bon/Ticket** de confirmare după plasarea comenzii
- **Formular contact** cu salvare mesaj în BD

### Admin
- **Login securizat** (parole hash cu `password_hash`)
- **Dashboard** cu statistici (comenzi, venituri, produse, mesaje)
- **Gestionare produse** (adăugare, editare inline cu modal, ștergere)
- **Vizualizare comenzi** cu toate detaliile
- **Vizualizare mesaje** din formularul de contact

## Cerințe tehnice îndeplinite

✔ Pornit de la template cu HTML + CSS (Săpt 2-3)  
✔ Informații din Pitești (adresă, contexte locale)  
✔ Formatări, pagini, meniuri complete  
✔ Fișier text în proiect (`info.txt`)  
✔ Scripturi PHP  
✔ Bază de date MySQL (Săpt 8)  
✔ Clase și obiecte PHP (Product, Order, Message, Database)  
✔ Design Pattern: Factory + Service + Singleton  
✔ UI modern, responsive  
✔ Tematică: Magazin produse IT  
