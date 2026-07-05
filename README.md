# Ma Pharmacie a Domicile

Application web et mobile pour la recherche de medicaments, la comparaison de prix, la commande avec livraison, le suivi sante et le backoffice pharmacie.

Le projet contient une API PHP/MySQL, un portail web client, une application mobile Expo/React Native, un backoffice et un serveur socket.

---

## Structure

- `api/` : endpoints PHP pour authentification, medicaments, commandes, paiement, chat, urgences et pharmacies de garde.
- `public/` : portail web client.
- `mobile/` : application mobile Expo (dev Expo Go + build APK).
- `backoffice/` : interface admin/pharmacie.
- `config/` : configuration base de donnees et services.
- `database/` : scripts SQL, installation et migrations.
- `socket/` : serveur Node.js temps reel.
- `uploads/` : fichiers envoyes par les utilisateurs, notamment ordonnances.

Scripts Windows :

- `LANCER-MOBILE.bat` : dev local Expo Go + API
- `LANCER-BACKOFFICE.bat` : backoffice local
- `BUILD-APK.bat` : build APK production pour cPanel

---

## Fonctionnalites

### Application mobile (APK)

- Interface **blanc / vert pharmacie / bleu hopital** avec mode sombre.
- Recherche medicaments par proximite + **medicaments courants** (Doliprane, Paracetamol, Efferalgan, Aspirine, Alcool, etc.).
- Comparateur de prix, panier, livraison, ordonnance.
- **Contacts urgence** personnels (parents, conjoint, freres, soeurs…) — appel en 1 tap, stockes sur le telephone.
- Pharmacies de garde, SAMU 185, hopitaux proches.
- Chat sante IA / expert, dossier medical.
- URL API **masquee** dans l'interface (securite).

### Web & backoffice

- Recherche de medicaments par disponibilite et proximite.
- Comparateur de prix.
- Panier et creation de commande.
- Estimation de livraison.
- Upload d'ordonnance.
- Pharmacies de garde.
- Infos urgences.
- Chat sante IA / expert.
- Dossier medical patient.
- Backoffice admin et pharmacie.

---

## Prerequis

- PHP avec PDO MySQL.
- MySQL ou MariaDB.
- Node.js et npm.
- Expo Go installe sur le telephone.
- Le PC et le telephone doivent etre sur le meme Wi-Fi pour le mode LAN.

---

## Installation

### 1. Base de donnees

Creer une base MySQL :

```sql
CREATE DATABASE ma_pharmacie_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Configurer les acces dans :

```text
config/database.local.php
```

Puis lancer l'installation :

```bash
php database/install_all.php
```

### 2. Dependances mobile

Depuis le dossier `mobile/` :

```bash
npm install
```

---

## Deploiement cPanel (production)

Guide complet : **[DEPLOIEMENT-CPANEL.md](DEPLOIEMENT-CPANEL.md)**

Resume :

1. Importer `database/install.sql` puis `php database/install_all.php`
2. Creer `config/database.local.php` sur le serveur (voir `config/database.example.php`)
3. Uploader le projet dans `public_html/` (exclure `mobile/`, `dev/`, `socket/` — voir `deploy-exclude.txt`)
4. Activer SSL et configurer CinetPay dans `config/cinetpay.php`
5. Definir `APP_URL=https://moulouck.devsione.ci` (variables d'environnement cPanel)

URLs production :

- Portail : `https://moulouck.devsione.ci/`
- Backoffice : `https://moulouck.devsione.ci/backoffice/`
- API : `https://moulouck.devsione.ci/api/`
- APK Android : `https://moulouck.devsione.ci/public/mapharmacie.apk`

---

## Build APK (production)

L'APK doit pointer vers le domaine cPanel, pas une IP locale. Sinon la recherche medicament echoue sur le telephone.

Double-cliquer :

```text
BUILD-APK.bat
```

Ce script :

1. ecrit `mobile/.env` avec `EXPO_PUBLIC_API_HOST=moulouck.devsione.ci`
2. lance `eas build` (APK Android via Expo)
3. produit `public/mapharmacie.apk` a uploader sur cPanel

Apres le build :

1. Uploader `public/mapharmacie.apk` dans `public_html/public/mapharmacie.apk`
2. Desinstaller l'ancienne app sur le telephone
3. Retelecharger depuis le portail puis reinstaller

Verifier l'API avant publication :

```text
https://moulouck.devsione.ci/api/medicaments/search.php?q=para
```

Compte Expo requis (gratuit sur [expo.dev](https://expo.dev)). Le projet EAS est deja configure dans `mobile/eas.json`.

---

## Lancement Rapide

### Mobile + API

Double-cliquer :

```text
LANCER-MOBILE.bat
```

Ce script :

- demarre l'API PHP sur `0.0.0.0:8000`,
- detecte l'IP Wi-Fi du PC,
- met a jour `mobile/.env` avec `EXPO_PUBLIC_API_HOST`,
- ouvre la page QR Expo,
- libere le port `8082` si une ancienne session Expo tourne,
- lance Expo en mode offline sur le port `8082`.

Dans la console, verifier que l'URL ressemble a :

```text
exp://192.168.1.30:8082
```

L'IP peut changer selon le Wi-Fi. Utiliser toujours celle affichee par le script.

### Backoffice

Double-cliquer :

```text
LANCER-BACKOFFICE.bat
```

Le backoffice s'ouvre ensuite sur :

```text
http://127.0.0.1:8000/backoffice/
```

---

## Lancement Manuel

API :

```bash
php -S 0.0.0.0:8000 router.php
```

Mobile :

```bash
cd mobile
npx expo start -c --port 8082 --offline
```

Si le telephone n'arrive pas a joindre l'API, verifier :

- que l'API tourne bien sur le port `8000`,
- que le telephone est sur le meme Wi-Fi,
- que le pare-feu Windows autorise PHP/Node,
- que `mobile/.env` contient la bonne IP du PC.

---

## Configuration Mobile

Fichier principal :

```text
mobile/config/api.js
```

Variable d'environnement (prioritaire au build) :

```text
mobile/.env
```

| Mode | Variable | URL API |
|------|----------|---------|
| Dev local (Expo Go) | `EXPO_PUBLIC_API_HOST=192.168.x.x` | `http://IP:8000/api` |
| Production (APK) | `EXPO_PUBLIC_API_HOST=moulouck.devsione.ci` | `https://moulouck.devsione.ci/api` |

- **`LANCER-MOBILE.bat`** met a jour `.env` avec l'IP Wi-Fi du PC (dev uniquement).
- **`BUILD-APK.bat`** force le domaine production avant le build EAS.
- Si `.env` est absent au build APK, le fallback production est `moulouck.devsione.ci` (voir `mobile/config/api.js`).

Fichiers mobile importants :

```text
mobile/App.js          — ecran principal
mobile/theme.js        — palette blanc / vert / bleu + mode sombre
mobile/constants.js    — medicaments courants, contacts urgence
mobile/ui.js           — icones vectorielles et animations
```

---

## Comptes de Test

### Patient Mobile / Web

- Nom : `Test User`
- Telephone : `0102030405`
- Mot de passe : `password`

Dans l'app mobile, on peut se connecter avec le nom `Test User` ou avec le telephone `0102030405`.

### Admin

- Local : `http://127.0.0.1:8000/backoffice/`
- Production : `https://moulouck.devsione.ci/backoffice/`
- Email : `admin@mapharmacie.ci`
- Mot de passe : `Admin@Mapharmacie2026`

### Pharmacie

- Local : `http://127.0.0.1:8000/backoffice/`
- Production : `https://moulouck.devsione.ci/backoffice/`
- Email : `plateau@mapharmacie.ci`
- Mot de passe : `password`

Autres comptes pharmacie possibles selon les donnees installees :

- `cocody@mapharmacie.ci`
- `yopougon@mapharmacie.ci`

---

## Logo

Les assets Expo personnalises sont dans :

```text
mobile/assets/logo-icon.png
mobile/assets/logo-adaptive-icon.png
mobile/assets/logo-splash-icon.png
mobile/assets/logo-favicon.png
mobile/assets/logo-mark.svg
```

Le logo combine :

- une maison pour le domicile,
- une croix medicale pour la pharmacie,
- un bouclier pour la confiance,
- une moto pour la livraison.

---

## Depannage

### Expo demande le port 8083

Fermer les anciennes fenetres Expo ou relancer `LANCER-MOBILE.bat`. Le script tente de liberer automatiquement le port `8082`.

### `TypeError: fetch failed` au demarrage Expo

Le lanceur mobile utilise `--offline` et `EXPO_NO_DEPENDENCY_VALIDATION=true` pour eviter les appels reseau de validation Expo.

### Erreur reseau dans l'app mobile (Expo Go / dev)

Verifier depuis le PC :

```text
http://127.0.0.1:8000/api/
```

Puis verifier que le telephone peut joindre :

```text
http://IP_DU_PC:8000/api/
```

Exemple :

```text
http://192.168.1.30:8000/api/
```

Si cela ne marche pas, autoriser PHP et Node.js dans le pare-feu Windows.

### L'APK plante au demarrage (Android)

Symptome : Android affiche « Cette application a plante plus de 10 fois ».

Solution (version **1.0.1+**) :

1. Desinstaller completement l'ancienne app « mobile » ou « Ma Pharmacie »
2. Uploader le nouvel `public/mapharmacie.apk` sur cPanel
3. Retelecharger et reinstaller depuis le site
4. Dans Android : Parametres > Batterie > ne pas mettre l'app en veille profonde

Corrections appliquees en v1.0.1 : GPS charge apres le demarrage, mode edge-to-edge desactive, icones securisees.

### Erreur API dans l'APK telecharge (production)

L'APK a ete compile avec une mauvaise URL (IP locale). Symptome : message « Connexion impossible » a la recherche.

Solution :

1. Relancer **`BUILD-APK.bat`**
2. Uploader le nouvel `public/mapharmacie.apk` sur cPanel
3. Desinstaller l'ancienne app et reinstaller
