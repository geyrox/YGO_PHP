# Nom du projet
YGO_PHP
## Présentation

Application web permettant de consulter et de gérer un catalogue de cartes YU-GI-OH! et de créer des decks personnalisés.

L'utilisateur pourra consulter les cartes disponibles, rechercher une carte grâce à différents filtres et afficher les informations détaillées d'une carte. Les utilisateurs possédant un compte pourront également créer et gérer leurs propres decks.

## Fonctionnalités principales

L'application permettra de :

- voir le catalogue des cartes
- rechercher une carte par son nom
- filtrer les cartes selon différents champs (type, attribut, niveau, etc.)
- consulter les informations détaillées d'une carte
- créer des decks
- ajouter ou supprimer des cartes dans un deck
- consulter et modifier ses decks
- créer un compte utilisateur
- se connecter et se déconnecter

## Utilisateurs

Les utilisateurs pourront créer un compte et se connecter à l'application.

Une fois connectés, ils pourront consulter les informations des cartes et créer leurs propres decks.

Chaque utilisateur pourra gérer ses decks personnels.

## Opération métier principale

L'opération métier principale est la création et la gestion de decks.

Un utilisateur connecté pourra sélectionner des cartes dans le catalogue, les ajouter à un deck, modifier son deck et supprimer des cartes.

## Modèle de données


### Données principales

- Cartes
- Decks
- Users
- Cartes_DDecks (table d'association entre les cartes et les decks)

### Relations principales

- Un utilisateur peut créer plusieurs decks.
- Un deck appartient à un seul utilisateur.
- Un deck peut contenir plusieurs cartes.
- Une carte peut être présente dans plusieurs decks.

### Relation N-N

La relation N-N se fait entre les Cartes et les Decks.

Une table d'association Cartes_Decks sera utilisée pour enregistrer les cartes présentes dans chaque deck.

Cette table pourra notamment contenir :

- l'identifiant du deck
- l'identifiant de la carte
- la quantité de cartes

### Authentification

L'entité Users pourra se connecter à l'application.

Les données nécessaires seront :

- un identifiant utilisateur
- un nom d'utilisateur
- une adresse e-mail
- un mot de passe

## Évolutions

L'application pourra évoluer avec de nouvelles fonctionnalités :

- ajout de nouvelles cartes au catalogue
- ajout de nouveaux filtres de recherche
- possibilité de partager ses decks
- affichage des cartes les plus utilisées
- classement des decks
- ajout d'une liste de cartes favorites
- possibilité d'importer ou d'exporter un deck
- amélioration de l'interface et du système de recherche