# Journal des modifications — Budgi

## Setup initial (2026-06-01)

### 1. `docker-compose.local.yml` — Ports changés
Docker Desktop occupait les ports 8080 et 8081.
- `8080:80` → `8090:80` (app)
- `8081:80` → `8091:80` (phpMyAdmin)

### 2. `Dockerfile` — Ajout de Composer
Composer n'était pas installé dans le conteneur.
```dockerfile
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
```

### 3. `Budgie/.env` — Fichier créé
Le fichier `.env` était absent du repo (normal, il est dans `.gitignore`).
Valeurs clés pour Docker local :
- `APP_ENV=local`
- `APP_URL=http://localhost:8090`
- `DB_HOST=db`
- `DB_DATABASE=budgie`
- `DB_USERNAME=budgieuser`
- `DB_PASSWORD=budgiepass`

> **Attention** : chaque développeur doit créer son propre `.env`. Copier `.env.example` et appliquer ces valeurs.

### 4. `entrypoint.sh` + `Dockerfile` — Automatisation du démarrage
Les commandes de premier lancement sont maintenant automatiques grâce à un script `entrypoint.sh`.
Il s'exécute à chaque démarrage du conteneur et fait dans l'ordre :
1. `composer install` — seulement si `vendor/` est absent
2. `key:generate` — seulement si `APP_KEY` est vide
3. `migrate` — Laravel ignore les migrations déjà jouées
4. Démarre Apache

Le Dockerfile a été mis à jour pour copier et exécuter ce script :
```dockerfile
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh
CMD ["/entrypoint.sh"]
```

**Lancement (premier démarrage ou rebuild) :**
```powershell
docker-compose -f docker-compose.local.yml down
docker-compose -f docker-compose.local.yml up -d --build
```

---

## Corrections de code (2026-06-01)

### 5. `DashboardController.php` — User ID dynamique
L'ID utilisateur était hardcodé à `1`.
```php
// Avant
$accounts = Account::where('user_id', 1)->get();

// Après
$accounts = Account::where('user_id', auth()->id())->get();
```

### 6. `profil.blade.php` — Typo dans le nom de route
Le lien "Mes Comptes" dans la navbar de la page profil pointait vers `route('dashboard>')` (avec un `>` en trop).
```php
// Avant
{{ route('dashboard>') }}

// Après
{{ route('dashboard') }}
```

---

## Ajout revenus et dépenses (2026-06-01)

### 7. `RevenusController.php` — Créé
Nouveau controller avec deux méthodes :
- `create` → affiche le formulaire, passe les comptes de l'utilisateur connecté et pré-sélectionne le compte si `account_id` est dans l'URL
- `store` → valide, convertit la fréquence en mois, enregistre en DB et redirige vers la page du compte

### 8. `DepensesController.php` — Créé
Même structure que `RevenusController`, mais pour les dépenses (`Expense` au lieu de `Income`).

### 9. `routes/web.php` — Ajout des routes revenus et dépenses
```php
Route::get('/revenus/nouveau', [RevenusController::class, 'create'])->name('revenus.create');
Route::post('/revenus', [RevenusController::class, 'store'])->name('revenus.store');

Route::get('/depenses/nouveau', [DepensesController::class, 'create'])->name('depenses.create');
Route::post('/depenses', [DepensesController::class, 'store'])->name('depenses.store');
```

### 10. `Models/Income.php` et `Models/Expense.php` — Ajout de `$fillable`
Les modèles n'avaient pas de `$fillable`, ce qui bloquait `::create()`.
```php
protected $fillable = [
    'account_id', 'short_name', 'description',
    'amount', 'is_recurring', 'recurrence_months',
    'start_date', 'end_date',
];
```

### 11. `account-detail.blade.php` — Ajout des boutons + Revenu et + Dépense
Deux liens ajoutés à côté de "+ Exception" dans l'en-tête de l'historique.
L'`account_id` est passé en paramètre URL pour pré-sélectionner le compte dans le formulaire.
```php
// Avant
<a href="#" style="font-size: 12px; color: #007AFF;">+ Ajouter Exception</a>

// Après
<div style="display:flex; gap:10px; align-items:center;">
    <a href="{{ route('revenus.create', ['account_id' => $account->id]) }}" style="font-size: 12px; color: #2E7D32;">+ Revenu</a>
    <a href="{{ route('depenses.create', ['account_id' => $account->id]) }}" style="font-size: 12px; color: #C62828;">+ Dépense</a>
    <a href="#" style="font-size: 12px; color: #007AFF;">+ Exception</a>
</div>
```

### 12. `revenus/create.blade.php` et `depenses/create.blade.php` — Corrections
Trois problèmes dans ces vues :
- `$compte->nom` → `$compte->short_name` (la colonne s'appelle `short_name` en DB)
- Pré-sélection du compte via `old('compte_id', $selectedAccountId)`
- `depenses/create` : titre corrigé ("Nouveau Revenu" → "Nouvelle Dépense"), action du formulaire corrigée (`revenus.store` → `depenses.store`), bouton corrigé
- Lien "Annuler" : `route('revenus.index')` (inexistant) → `url()->previous()` (retour à la page précédente)

### 13. `layouts/app.blade.php` — Ajout de `@yield('styles')`
Le layout ne contenait pas de `@yield('styles')`, donc le CSS défini dans `@section('styles')` des vues n'était jamais injecté. Les formulaires apparaissaient sans style.
```html
<!-- Avant : pas de yield styles -->
<style>
    /* styles du layout */
</style>

<!-- Après : le CSS des vues est injecté dans le même bloc -->
<style>
    /* styles du layout */
    @yield('styles')
</style>
```

### 14. `revenus/create.blade.php` et `depenses/create.blade.php` — Réécriture complète du CSS
Les vues utilisaient des classes Bootstrap (`row`, `col-8`, `col-4`, `d-flex`, `gap-3`, `mb-3`…) mais Bootstrap n'est pas installé dans le projet. Tout le layout tombait en colonne sans espacement.

Réécriture complète avec du CSS pur (flexbox) :
- `row` + `col-X` → `.form-row` avec `flex` et `.form-group` enfants
- `d-flex gap-3 justify-content-end` → `.form-actions` avec `display:flex; justify-content:flex-end`
- `mb-3`, `pb-3` → margins inline ou classes CSS dédiées
- Ajout de `:root { --budgie-blue: #1565C0; }` (variable manquante)
- Formulaire dépenses : bordure rouge `#C62828` au lieu du bleu pour distinguer visuellement
- Champ "Vers le compte" : remplacé le `<select disabled>` par un texte simple + `<input type="hidden">`

---

## Problèmes fréquents

| Problème | Cause | Solution |
|---|---|---|
| Liens en `https://` | `APP_ENV=production` dans `.env` | Mettre `APP_ENV=local` + `config:clear` |
| Erreur 500 au démarrage | `.env` absent ou `APP_KEY` vide | Créer `.env` + `artisan key:generate` |
| `vendor/autoload.php` not found | `composer install` jamais lancé | `docker exec ... composer install` |
| Port déjà alloué | Docker Desktop utilise 8080/8081 | Utiliser les ports 8090/8091 |
