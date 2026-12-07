# Mini Blog frontend

Vue 3 + TypeScript + Vite + Tailwind CSS v4. Instalacija i Docker servisi opisani su u root README.md fajlu.

Pokretanje: npm.cmd run dev
Provera tipova: npm.cmd run type-check
Build: npm.cmd run build

Vite razvojni proxy prosledjuje /api zahteve na http://127.0.0.1:8000.

App.vue povezuje zajednički header, HomePage i footer. Komponente su grupisane u src/components/layout, blog i ui. HomePage prosleđuje demo podatke prikaznim komponentama kroz props. Polje pretrage je neaktivni deo dizajna, a kategorije su statična lista bez klik filtriranja. Pretragu i filtriranje ćemo implementirati preko backenda; frontend trenutno nema tu logiku.

Demo sadržaj je u src/data/home.ts, a frontend tipovi u src/types/blog.ts. Tipovi nisu ugovor Laravel API-ja; mapiranje odgovora dodajemo kada dogovorimo endpoint-e. Svih šest demo članaka prikazuje se zajedno, a brojevi kategorija odgovaraju tim podacima. Linkovi ka detaljima članaka, About, Contact i Privacy su placeholderi.

Tailwind se obrađuje kroz Vite plugin, a ulazni CSS je src/assets/main.css. Posle instalacije paketa ili izmene Vite konfiguracije restartuj npm.cmd run dev.
