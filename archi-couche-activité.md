# TP – Architecture en Couches (2-tiers et 3-tiers)

## Partie 1 – Architecture 2-tiers

### Principe général

| Couche | Description | Contenu typique |
|:--------|:-------------|:----------------|
| **Client** | Interface et logique métier dans le même bloc | - Interface utilisateur<br>- Validation<br>- Traitement métier |
| **Serveur (Base de données)** | Gère uniquement la persistance des données | - Stockage<br>- Requêtes SQL<br>- Transactions |

#### Schéma de l’architecture 2-tiers

┌────────────────────────────────────────────┐
│ COUCHE CLIENT │
│────────────────────────────────────────────│
│ Interface Utilisateur + Logique Métier │
│ (Affichage, Validation, Traitements) │
└────────────────────────────────────────────┘
│
▼
┌────────────────────────────────────────────┐
│ COUCHE SERVEUR │
│────────────────────────────────────────────│
│ Base de Données / Stockage Persistant │
│ (Opérations SQL, Gestion des Requêtes) │
└────────────────────────────────────────────┘


### Avantages

| Avantage | Explication |
|:----------|:-------------|
| Simplicité | Peu de couches à gérer, développement rapide |
| Performance directe | Communication directe entre interface et base |
| Coût faible | Bon choix pour petits projets ou prototypes |

### Inconvénients

| Inconvénient | Explication |
|:--------------|:-------------|
| Couplage fort | L’interface dépend de la logique et de la base |
| Difficulté de maintenance | Modifier une partie casse souvent le reste |
| Réutilisation limitée | Impossible de réutiliser la logique métier ailleurs |
| Testabilité faible | Pas de séparation claire des responsabilités |


### Questions

| Question | Réponse  |
|:----------|:-----------------|
| Où est la logique de validation ? | Dans l’interface utilisateur |
| Si on ajoute une interface web ? | Il faut dupliquer toute la logique |
| Peut-on tester la logique métier seule ? | Non, tout est couplé à l’interface |
| Où sont les couplages forts ? | Entre Interface ↔ Logique métier ↔ Base de données |



### Exemple – Application de Bibliothèque (2-tiers)

| Élément | Rôle | Problème |
|:----------|:------|:----------|
| `InterfaceBibliotheque` | Interface console et logique de validation | Mélange des responsabilités |
| `GestionnaireBD` | Accès direct à la base | Couplé au code de présentation |
| `Livre` | Modèle de données simple | Correct, mais trop dépendant de l’interface |

#### Structure du projet
├── Interface/
│ ├── EcranPrincipal
│ ├── EcranAjoutLivre
│ └── EcranRecherche
├── Modèles/
│ └── Livre
└── BaseDeDonnées/
└── GestionnaireBD

#### Class `Livre`

```pseudo
CLASSE Livre
    ATTRIBUTS:
        - isbn : Chaîne
        - titre : Chaîne
        - auteur : Chaîne
        - annee : Entier
        - disponible : Booléen

    CONSTRUCTEUR(isbn, titre, auteur, annee)
        this.isbn = isbn
        this.titre = titre
        this.auteur = auteur
        this.annee = annee
        this.disponible = VRAI
    FIN CONSTRUCTEUR

    FONCTION afficherInfo() : Chaîne
        statut = SI disponible ALORS "Disponible" SINON "Emprunté"
        RETOURNER titre + " par " + auteur + " (" + annee + ") - " + statut
    FIN FONCTION
FIN CLASSE
### Diagramme UML – Architecture 2-tiers
┌─────────────────────────────────────────┐
│ InterfaceBibliotheque │
│─────────────────────────────────────────│
│ - gestionnaireBD : GestionnaireBD │
│─────────────────────────────────────────│
│ + AfficherMenu() │
│ + AjouterLivreInterface() │
│ + AfficherTousLesLivres() │
│ + RechercherLivreInterface() │
│ + EmprunterLivreInterface() │
│ + RetournerLivreInterface() │
│ + Exécuter() │
│─────────────────────────────────────────│
│ LOGIQUE MÉTIER ICI (validation, etc.) │
└─────────────────────────────────────────┘
│ utilise
▼
┌─────────────────────────────────────────┐
│ GestionnaireBD │
│─────────────────────────────────────────│
│ - connexion : ConnexionBD │
│─────────────────────────────────────────│
│ + AjouterLivre(livre) │
│ + ObtenirTousLesLivres() │
│ + RechercherLivre(isbn) │
│ + EmprunterLivre(isbn) │
│ + RetournerLivre(isbn) │
└─────────────────────────────────────────┘
```
#### Class GestionnaireBD

```
ATTRIBUTS:
- connexion : ConnexionBD

    CONSTRUCTEUR()
        connexion = CréerConnexion("bibliotheque.db")
        InitialiserTables()
    FIN CONSTRUCTEUR

    FONCTION InitialiserTables()
        REQUÊTE SQL:
            CREATE TABLE IF NOT EXISTS livres (
                isbn TEXT PRIMARY KEY,
                titre TEXT NOT NULL,
                auteur TEXT NOT NULL,
                annee INTEGER,
                disponible INTEGER DEFAULT 1
            )
    FIN FONCTION

    FONCTION AjouterLivre(livre : Livre) : Booléen
        ESSAYER
            INSÉRER DANS livres (...)
            RETOURNER VRAI
        ATTRAPER Exception
            RETOURNER FAUX
        FIN ESSAYER
    FIN FONCTION

    FONCTION ObtenirTousLesLivres() : Liste<Livre>
        REQUÊTE SQL: SELECT * FROM livres
        RETOURNER liste de Livre
    FIN FONCTION

    FONCTION RechercherLivre(isbn : Chaîne) : Livre
        REQUÊTE SQL: SELECT * FROM livres WHERE isbn = ?
        RETOURNER livre ou NULL
    FIN FONCTION

    FONCTION EmprunterLivre(isbn)
        UPDATE livres SET disponible=0 WHERE isbn=isbn AND disponible=1
    FIN FONCTION

    FONCTION RetournerLivre(isbn)
        UPDATE livres SET disponible=1 WHERE isbn=isbn
    FIN FONCTION
FIN CLASS
```
#### Class InterfaceBibliotheque
```
ATTRIBUTS:
- gestionnaireBD : GestionnaireBD

    FONCTION AjouterLivreInterface()
        LIRE isbn, titre, auteur, annee
        VALIDATION (dans l’interface !)
        SI valide ALORS gestionnaireBD.AjouterLivre(livre)
    FIN FONCTION

    FONCTION EmprunterLivreInterface()
        LIRE isbn
        gestionnaireBD.EmprunterLivre(isbn)
    FIN FONCTION

    FONCTION Exécuter()
        TANT QUE VRAI
            choix = AfficherMenu()
            APPELER fonction correspondante
        FIN TANT QUE
    FIN FONCTION
FIN CLASS
```

#### Diagramme UML
┌─────────────────────────────────────────┐
│ InterfaceBibliotheque │
│ - gestionnaireBD : GestionnaireBD │
│ + AfficherMenu(), + AjouterLivreInterface() ... │
│ LOGIQUE MÉTIER ICI │
└─────────────────────────────────────────┘
│ utilise
▼
┌─────────────────────────────────────────┐
│ GestionnaireBD │
│ - connexion : ConnexionBD │
│ + AjouterLivre(), + RechercherLivre(), etc. │
└─────────────────────────────────────────┘


## Partie 2 – Architecture 3-tiers

### Principe général

| Couche | Rôle principal | Exemples de classes |
|:--------|:----------------|:--------------------|
| **Présentation (UI)** | Affiche et collecte les données utilisateur | `InterfaceConsole`, `InterfaceWeb` |
| **Logique métier (Business Layer)** | Contient les règles, validations, calculs | `ServiceBibliotheque` |
| **Accès aux données (Data Access Layer)** | Interagit avec la base, gère les requêtes | `LivreDAO`, `ConnexionBD` |

#### Schéma de l’architecture 3-tiers

┌────────────────────────────────────────────┐
│ COUCHE PRÉSENTATION (UI) │
│────────────────────────────────────────────│
│ InterfaceConsole / InterfaceWeb / API │
│ (Affichage et saisie de données) │
└────────────────────────────────────────────┘
│
▼
┌────────────────────────────────────────────┐
│ COUCHE LOGIQUE MÉTIER │
│────────────────────────────────────────────│
│ ServiceBibliotheque │
│ (Validation, Règles métier, Calculs) │
└────────────────────────────────────────────┘
│
▼
┌────────────────────────────────────────────┐
│ COUCHE ACCÈS DONNÉES (DAO) │
│────────────────────────────────────────────│
│ LivreDAO / ConnexionBD │
│ (CRUD, Requêtes SQL, Persistance) │
└────────────────────────────────────────────┘


---

### Avantages

| Avantage | Description |
|:----------|:-------------|
| Séparation claire | Chaque couche a un rôle bien défini |
| Réutilisabilité | La logique métier peut servir à plusieurs interfaces |
| Maintenance facilitée | Modification d’une couche sans casser les autres |
| Testabilité | Tests unitaires possibles sur chaque partie |
| Scalabilité | Architecture adaptée aux applications distribuées |

### Inconvénients

| Inconvénient | Description |
|:--------------|:-------------|
| Complexité plus grande | Nécessite plus de structure au départ |
| Temps de développement plus long | Plus de code et de classes à maintenir |
| Performance | Légère perte due aux appels inter-couches |


### Exemple – Application de Bibliothèque (3-tiers)

| Couche | Classe principale | Rôle | Particularité |
|:--------|:------------------|:------|:----------------|
| **Données** | `LivreDAO`, `ConnexionBD` | Gère la base et les requêtes | Aucune logique métier |
| **Métier** | `ServiceBibliotheque` | Gère les validations, les règles et les stats | Indépendante de la BD |
| **Présentation** | `InterfaceConsole` | Dialogue avec l’utilisateur | Appelle seulement le service métier |

#### Structure du projet
├── Présentation/
│   └── InterfaceConsole
├── Métier/
│   └── ServiceBibliotheque
├── Données/
│   ├── LivreDAO
│   └── ConnexionBD
└── Modèles/
└── Livre

#### Couche Données
```
CLASS ConnexionBD
FONCTION InitialiserBD()
CREATE TABLE IF NOT EXISTS livres (...)
FIN FONCTION
FIN CLASSE

CLASSE LivreDAO
FONCTION Créer(livre)
INSERT INTO livres (...)
FIN FONCTION

    FONCTION TrouverTous()
        SELECT * FROM livres
    FIN FONCTION

    FONCTION TrouverParISBN(isbn)
        SELECT * FROM livres WHERE isbn = ?
    FIN FONCTION

    FONCTION MettreAJourDisponibilite(isbn, disponible)
        UPDATE livres SET disponible = ? WHERE isbn = ?
    FIN FONCTION
FIN CLASS
```

#### Couche logique métier
```
CLASS ServiceBibliotheque
ATTRIBUTS:
- livreDAO : LivreDAO

    FONCTION AjouterLivre(...)
        VALIDATION des champs
        VÉRIFICATION doublons
        SI tout valide ALORS livreDAO.Créer(livre)
    FIN FONCTION

    FONCTION EmprunterLivre(isbn)
        livre = livreDAO.TrouverParISBN(isbn)
        SI livre.disponible ALORS
            livreDAO.MettreAJourDisponibilite(isbn, FAUX)
    FIN FONCTION

    FONCTION RetournerLivre(isbn)
        livreDAO.MettreAJourDisponibilite(isbn, VRAI)
    FIN FONCTION

    FONCTION ObtenirStatistiques()
        total = nb livres
        disponibles = nb livres disponibles
        tauxEmprunt = (empruntés / total) * 100
    FIN FONCTION
FIN CLASS
```

#### Couche présentation
```
CLASS InterfaceConsole
ATTRIBUTS:
- service : ServiceBibliotheque

    FONCTION AfficherMenu()
        AFFICHER "1. Ajouter un livre"
        AFFICHER "2. Afficher tous les livres"
        AFFICHER "3. Rechercher un livre"
        AFFICHER "4. Emprunter un livre"
        AFFICHER "5. Retourner un livre"
        AFFICHER "6. Statistiques"
        AFFICHER "7. Quitter"
    FIN FONCTION

    FONCTION AjouterLivre()
        LIRE isbn, titre, auteur, annee
        (succès, message) = service.AjouterLivre(...)
        AFFICHER message
    FIN FONCTION

    FONCTION Exécuter()
        TANT QUE VRAI
            choix = AfficherMenu()
            SELON choix:
                CAS 1: AjouterLivre()
                CAS 2: AfficherTousLesLivres()
                ...
        FIN TANT QUE
    FIN FONCTION
FIN CLASS
```


#### Flux de communication entre couches
Utilisateur
│
▼
InterfaceConsole → ServiceBibliotheque → LivreDAO → Base de données
│ │ │
│ Résultats formatés ←│ Objets métier ← │
└──────────────────────────────────────────────┘


### Diagramme UML – Architecture 3-tiers

┌─────────────────────────────────────────┐
│ InterfaceConsole │
│─────────────────────────────────────────│
│ - service : ServiceBibliotheque │
│─────────────────────────────────────────│
│ + AfficherMenu() │
│ + AjouterLivre() │
│ + AfficherTousLesLivres() │
│ + AfficherLivresDisponibles() │
│ + RechercherLivre() │
│ + EmprunterLivre() │
│ + RetournerLivre() │
│ + AfficherStatistiques() │
└─────────────────────────────────────────┘
│ appelle
▼
┌─────────────────────────────────────────┐
│ ServiceBibliotheque │
│─────────────────────────────────────────│
│ - livreDAO : LivreDAO │
│─────────────────────────────────────────│
│ + AjouterLivre(...) │
│ + EmprunterLivre(...) │
│ + RetournerLivre(...) │
│ + ObtenirStatistiques() │
│ + RechercherParAuteur() │
└─────────────────────────────────────────┘
│ utilise
▼
┌─────────────────────────────────────────┐
│ LivreDAO │
│─────────────────────────────────────────│
│ - connexionBD : ConnexionBD │
│─────────────────────────────────────────│
│ + Créer(livre) │
│ + TrouverTous() │
│ + TrouverParISBN() │
│ + MettreAJourDisponibilite() │
└─────────────────────────────────────────┘



