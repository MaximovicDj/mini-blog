# Mini Blog frontend

Vue 3 + TypeScript + Vite + Tailwind CSS v4. Instalacija i Docker servisi opisani su u root README.md fajlu.

Pokretanje: npm.cmd run dev
Provera tipova: npm.cmd run type-check
Build: npm.cmd run build

Vite razvojni proxy prosledjuje /api zahteve na http://127.0.0.1:8000.

App.vue prikazuje RouterView. Rute su definisane u src/router/index.ts: /, /login i /register. MainLayout dodaje header i footer početnoj stranici; auth stranice ih nemaju. Komponente su grupisane u src/components/layout, auth, blog i ui. HomePage prosleđuje demo podatke prikaznim komponentama kroz props. Polje pretrage je neaktivni deo dizajna, a kategorije su statična lista bez klik filtriranja. Pretragu i filtriranje ćemo implementirati preko backenda; frontend trenutno nema tu logiku.

Demo sadržaj je u src/data/home.ts, a frontend tipovi u src/types/blog.ts. Tipovi nisu ugovor Laravel API-ja; mapiranje odgovora dodajemo kada dogovorimo endpoint-e. Svih šest demo članaka prikazuje se zajedno, a brojevi kategorija odgovaraju tim podacima. Linkovi ka detaljima članaka, About, Contact i Privacy su placeholderi.

Tailwind se obrađuje kroz Vite plugin, a ulazni CSS je src/assets/main.css. Posle instalacije paketa ili izmene Vite konfiguracije restartuj npm.cmd run dev.

Login i Register UI otvaraju se preko /login i /register linkova kroz Vue Router. Stranice koriste AuthCard iz src/components/auth i opštu FormField komponentu iz src/components/ui. Forme imaju lokalni v-model, ne šalju podatke i nisu povezane sa autentifikacijom; prikaz/sakrivanje lozinke je samo UI interakcija.

FormField podržava v-model za tekst i brojeve, opcioni required (podrazumevano false), disabled, readonly, label, placeholder, autocomplete, hint i error. id i name su opcioni; bez id komponente generišu jedinstvene identifikatore. Dodatni HTML atributi i događaji, poput maxlength, min, max, step, pattern, inputmode i @blur, prosleđuju se input elementu, kao i class/style. Roditelj prosleđuje poruku greške; komponenta ne implementira poslovnu validaciju. Metoda focus() dostupna je preko template ref-a.

Ruter koristi HTML5 history. Vite podržava direktno otvaranje i osvežavanje frontend ruta. Produkcioni hosting treba da vraća frontend index.html za frontend rute poput /login i /register; /api zahtevi pripadaju Laravel-u.

FormField error prihvata string ili niz poruka. Poruke se prikazuju ispod polja uz crveni okvir i aria-invalid. Prazna poruka ili niz ne prikazuju grešku. Login i Register imaju errors stanje povezano sa svakim poljem; za sada je prazno. Tipovi FieldError i FormErrors su u src/types/forms.ts. Kada povežemo backend, errors se popunjava porukama iz odgovora.
