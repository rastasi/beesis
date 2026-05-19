<?php

//Ez a fájl tartalmazza a BeeSis rendszer beállításait.


// A BeeSis által használt adminisztrációs jelszó
$adminpass = 'cicus';

// Az alapértelmezett stíluslap. A választók a 'styles' könyvtárban találhatók.
$style = 'style.css';

// A címsorban és a fejlécben megjelenítendő cím
$cim = "Babylon's System Corporation";

// A MySQL adatbázis-szerver neve
$bazis_host = 'beesis-db';

// Felhasználónév a MySQL Adatbázishoz
$bazis_user = 'root';

// A felasználónévhez tartozó jelszó.
$bazis_jelszo ='toor';

// Az atatbázis-szerveren belül használandó adatbázis neve.
$bazis_nev = 'database';

// Itt adhatod meg hogy ha a bejelentkezett felhasználó nem használja fórumot, hány másodperc után szedje ki a rendszer az Online Felhasználók listájából.
$online_limit = 60;

//Egy oldalon egyszerre megjelenített hozzászólások száma.
$pagelimit = 10;

// A BeeSis rendszeren belül érvényes házirend. Amennyiben egy felhasználó ezt megsérti, ajánlatos a törölni a rendszerből. (A ' jel használata szintaktikai hibát okoz, kérlek mellőzd)
$manual = '
Kérlek figyelmesen olvasd el ezt a szabályzatot, a későbbi gondok elkerülésének érdekében.
Az oldalon tiltott minden agressziót kiváltó, sátánista, rasszista vagy fasiszta téma és aláírás.
Hungaristák kíméljenek.
';

?>
