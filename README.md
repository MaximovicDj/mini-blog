# Mini Blog — razvojno okruženje

Laravel REST API i odvojena Vue 3 aplikacija u jednom repozitorijumu. Prva etapa sadrži instalaciju i proveru povezivanja. CRUD, pretraga, kategorije, tagovi, prijava i role dolaze kasnije.

## Preduslovi

- Docker Desktop sa aktivnim Linux engine-om i Docker Compose v2.
- Node.js `^20.19.0 || >=22.12.0` i npm. Provereno sa Node 24.11.1.
- PowerShell i Git. Lokalni PHP, Composer i Ubuntu terminal nisu potrebni.
- Slobodni lokalni portovi 5173, 8000, 8080 i 8025.

## Prva instalacija

Iz ovog foldera pokreni:

Pre ponovne instalacije zaustavi aktivni `npm run dev` ili build proces pomoću Ctrl+C u njegovom terminalu. Na Windowsu taj proces može držati Rollup fajl zaključan, pa `npm ci` tada prijavljuje `EPERM`. Setup proverava dostupnost tog fajla pre instalacije.

```powershell
powershell.exe -NoProfile -ExecutionPolicy Bypass -File .\scripts\setup.ps1
```

`Bypass` važi samo za taj proces; ne menja sistemsku execution policy postavku.

Skripta proverava Docker, kopira nedostajuće `.env` fajlove, gradi PHP image, instalira Composer zavisnosti u kontejneru, generiše nedostajući APP_KEY, pokreće MySQL, phpMyAdmin i Mailpit, izvršava migracije i pokreće API. Zatim instalira frontend pomoću `npm ci` i izvršava provere. Postojeći `.env`, APP_KEY i podaci u bazi čuvaju se pri ponovnom pokretanju skripte.

Pri prvom `composer install` nastaje `backend/composer.lock`, koji treba čuvati u Git-u. `frontend/package-lock.json` takođe se čuva u Git-u. Naredne instalacije koriste zaključane verzije.

U posebnom terminalu pokreni Vue:

```powershell
cd frontend
npm.cmd run dev
```

| Servis | Adresa |
| --- | --- |
| Vue | http://localhost:5173 |
| Laravel health API | http://localhost:8000/api/health |
| phpMyAdmin | http://localhost:8080 |
| Mailpit | http://localhost:8025 |

Početna Vue stranica prikazuje MyBlog dizajn sa lokalnim demo podacima. Polje pretrage je neaktivno, a kategorije su statična lista bez filtriranja klikom. Pretragu i filtriranje ćemo raditi preko backenda. Povezivanje sadržaja sa API-jem dolazi kasnije. API/MySQL vezu proverava `scripts/verify.ps1` ili direktan zahtev na `/api/health`. Vite prosleđuje `/api` zahteve na `127.0.0.1:8000`.

## Konfiguracija

- Root `.env` služi Docker Compose-u. Njegove `DB_*` vrednosti koriste i MySQL i backend kontejner, tako da imaju iste kredencijale.
- `backend/.env` sadrži Laravel konfiguraciju. Compose prosleđuje DB vrednosti iz root konfiguracije kao environment promenljive, koje imaju prednost nad tim fajlom.
- U phpMyAdmin-u se prijavi pomoću `DB_USERNAME` i `DB_PASSWORD` iz root `.env`. Podrazumevano: korisnik `mini_blog`, lozinka `local_blog_password`, baza `mini_blog`.
- Root lozinka služi inicijalizaciji MySQL-a. Backend koristi zasebnog korisnika.
- MySQL nema objavljen port na hostu. Pristup je preko Docker mreže ili phpMyAdmin-a.
- SMTP adresa iz Laravel kontejnera je `mailpit:1025`. Mailpit čuva test mejlove lokalno i ne prosleđuje ih spoljnim primaocima.
- Laravel koristi file cache, file sesije i sync queue. Nema Redis-a niti queue worker-a.
- `.env` fajlovi, `vendor`, `node_modules` i build izlazi nisu u Git-u.

MySQL inicijalizacione promenljive važe pri kreiranju praznog volume-a. Kasnija promena lozinke samo u `.env` ne menja postojeće MySQL naloge. Za postojeću bazu promeni nalog kroz SQL i uskladi konfiguraciju.

## Svakodnevne komande

Pokretanje backend-a i servisa:

```powershell
docker compose up -d --wait
docker compose ps
```

Zaustavljanje, uz očuvanje baze:

```powershell
docker compose down
```

Migracije i logovi:

```powershell
docker compose exec backend php artisan migrate
docker compose logs -f backend
```

Composer i Artisan uvek se izvršavaju kroz kontejner:

```powershell
docker compose exec backend composer install
docker compose exec backend php artisan route:list
```

## Provere

```powershell
powershell.exe -NoProfile -ExecutionPolicy Bypass -File .\scripts\verify.ps1
```

Skripta proverava Composer konfiguraciju, Laravel testove, TypeScript i produkcioni frontend build, stvarni API/MySQL odgovor, phpMyAdmin i Mailpit HTTP dostupnost. Šalje jedan test mejl kroz Laravel SMTP i potvrđuje da se pojavio u Mailpit-u. Sadržaj mejla možeš otvoriti na Mailpit adresi.

Pojedinačne komande:

```powershell
docker compose exec backend php artisan test
docker compose exec backend php /opt/mini-blog/scripts/send-test-mail.php
Invoke-RestMethod http://localhost:8000/api/health
```

U `frontend/`:

```powershell
npm.cmd run type-check
npm.cmd run build
```

Health endpoint vraća HTTP 200 sa `{"status":"ok","database":"connected"}`. Ako upit bazi ne uspe, vraća HTTP 503 sa `{"status":"error","database":"unavailable"}`. Feature testovi proveravaju oba odgovora i da interni detalji greške ne izlaze u JSON.

Za proveru stvarnog prekida veze zaustavi samo MySQL i ponovi zahtev:

```powershell
docker compose stop mysql
curl.exe -i http://localhost:8000/api/health
docker compose up -d --wait mysql
Invoke-RestMethod http://localhost:8000/api/health
```

Za proveru trajnosti baze uporedi listu izvršenih migracija pre i posle uklanjanja kontejnera:

```powershell
docker compose exec backend php artisan migrate:status
docker compose down
docker compose up -d --wait
docker compose exec backend php artisan migrate:status
```

Sve migracije treba da ostanu označene kao izvršene; named volume se čuva. Za vizuelnu proveru otvori Vue, prijavi se u phpMyAdmin i otvori test mejl u Mailpit-u.

`npm run build` proverava frontend, ali produkcioni deployment i njegovo API rutiranje nisu deo ove razvojne postavke. Vite proxy važi za `npm run dev`.

## Reset baze — briše podatke

**Sledeća komanda uklanja MySQL volume i sve podatke u njemu.** Koristi je samo kada želiš praznu razvojnu bazu:

```powershell
docker compose down --volumes
docker compose up -d --wait
docker compose exec backend php artisan migrate
```

## Ako Docker nije dostupan

Prvo proveri `docker info` u svom PowerShell terminalu. Ako tu radi, a agent dobija `Access is denied` za Docker named pipe, problem je u pristupu iz agentove sesije. Setup skriptu možeš izvršiti u svom terminalu; nije potrebno izlagati Docker daemon preko nezaštićenog TCP porta.
