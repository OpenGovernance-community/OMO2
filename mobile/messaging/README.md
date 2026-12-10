# Messagerie OMO

L’application utilise le serveur HTTPS saisi au démarrage. Une fois le compte OMO connecté, les organisations dont il est membre s’affichent en haut. Le bouton **Changer de serveur** ferme la session de l’instance en cours et permet d’en choisir une autre.

## Installer le module serveur

Déployez cette version d’OMO sur chaque instance qui doit répondre à l’application et appliquez les migrations du dépôt. Le flux habituel de publication lance la commande suivante.

```bash
php scripts/run-migrations.php
```

Pour un essai avec une session OMO dans le navigateur, ouvrez `/omo/messages/` sur l’instance. L’appareil mobile doit pouvoir joindre le serveur en HTTPS avec un certificat reconnu par le système. L’application accepte l’adresse racine et les liens sous `/omo/` de l’instance.

## Construire l’application

Depuis `mobile/messaging`, avec Node.js 22 ou ultérieur.

```bash
npm ci
npm run sync
```

- **Android.** Lancez `npx cap open android`. Le projet utilise le SDK 36 et Java 21. Android Studio permet de lancer l’application sur un téléphone ou de produire le paquet AAB signé.
- **iPhone.** Sur macOS, lancez `npx cap open ios` dans un environnement avec Xcode 26 ou ultérieur. Le projet utilise Swift Package Manager. Choisissez l’équipe de signature avant de lancer l’application sur un iPhone ou de générer une archive TestFlight.

L’identifiant de cette version est `org.omo2.messaging`. Si l’identifiant est modifié avant publication, le schéma de retour doit aussi être modifié dans le client, les deux projets natifs et `omo/api/messaging/shared.php`.

## Tester avec l’émulateur Android sous Windows

Depuis la racine du dépôt, démarrez OMO, MariaDB et Mailpit. Le serveur local doit présenter un certificat `mkcert` valide pour `localhost`. La configuration du certificat se trouve dans le [guide Docker](../../docs/DOCKER.md).

```powershell
docker compose up -d db app mailpit
docker compose exec -T app php scripts/run-migrations.php
Set-Location mobile/messaging
npm.cmd ci
npm.cmd run build
npx.cmd cap sync android
npx.cmd cap open android
```

Dans Android Studio, installez le SDK Android 16 (API 36), Android Emulator et Android SDK Platform-Tools via **SDK Manager**. Sélectionnez Java 21 dans le réglage **Gradle JDK**. Dans **Device Manager**, créez et démarrez un Pixel avec une image Android 16 **Google Play** pour disposer de Chrome. Sélectionnez la variante `debug` pour le test local.

Avec l’émulateur démarré, exécutez les commandes suivantes dans PowerShell. Adaptez le chemin d’ADB si vous avez déplacé le SDK.

```powershell
$adb = "$env:LOCALAPPDATA\Android\Sdk\platform-tools\adb.exe"
$ca = Join-Path ((mkcert -CAROOT).Trim()) 'rootCA.pem'
& $adb -e reverse tcp:8443 tcp:443
& $adb -e push $ca /sdcard/Download/omo-local-ca.crt
```

Dans les paramètres de l’émulateur, recherchez **Installer un certificat**. Choisissez **Certificat d’autorité de certification (CA)** et installez `omo-local-ca.crt` depuis **Téléchargements**. La variante Android `debug` accepte ce certificat pour les requêtes HTTPS à `localhost`. La redirection ADB relie le port 8443 de l’émulateur au port 443 de Windows. Relancez la commande `reverse` si la redirection est perdue après un redémarrage.

Ouvrez `https://localhost:8443/omo/api/messaging/mobile.php?action=server` dans Chrome sur l’émulateur. La réponse attendue est `{"protocol":1}`, avec une connexion HTTPS valide. Cliquez ensuite sur **Run** dans Android Studio et saisissez `https://localhost:8443` dans la messagerie. Connectez-vous avec un compte du serveur Docker. Si OMO demande un code par e-mail, récupérez-le dans Mailpit sur le PC à `http://localhost:8025`. Dans Chrome, touchez **Autoriser**, puis **Ouvrir la messagerie**.

Pour voir des canaux dans **Mes canaux**, utilisez un compte qui a une affiliation active à un cercle ou à un rôle de l’organisation.

## Accès aux canaux et synchronisation

- **Mes canaux** regroupe les cercles et rôles qui ont une affiliation directe active pour le compte. **Tous les canaux** affiche aussi les canaux visibles de l’organisation. Leur contenu est réservé aux membres du canal et aux responsables de l’organisation.
- Le créateur d’un fil, les responsables du canal et les responsables de l’organisation peuvent le renommer, l’archiver et le rouvrir. Un fil archivé conserve son historique en lecture seule.
- La conversation ouverte charge les nouveaux messages par identifiant toutes les 2,5 secondes au premier plan. L’historique se charge par pages et les non-lus se synchronisent côté serveur. Les notifications push en arrière-plan font partie d’une version ultérieure.
- L’autorisation se déroule dans le navigateur du téléphone. Le code est à usage unique et vérifié par PKCE. La session mobile de 30 jours est conservée dans le stockage sécurisé de l’appareil. OMO vérifie à chaque appel l’état du compte, sa version de sécurité et ses droits sur le canal.
