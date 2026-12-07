\# Conception de la base de données — Portail des activités du campus



\## 1. Dictionnaire des données



| Donnée | Rôle | Type SQL | Contraintes |

| :--- | :--- | :--- | :--- |

| `id\_compte` | Identifiant unique d'un membre | `INT` | Clé primaire, `AUTO\_INCREMENT` |

| `nom` | Nom du membre | `VARCHAR(100)` | `NOT NULL` |

| `prenom` | Prénom du membre | `VARCHAR(100)` | `NOT NULL` |

| `email` | Adresse électronique de connexion | `VARCHAR(150)` | `NOT NULL`, `UNIQUE` |

| `mot\_de\_passe` | Mot de passe haché (`password\_hash`) | `VARCHAR(255)` | `NOT NULL` |

| `id\_categorie` | Identifiant de la catégorie | `INT` | Clé primaire, `AUTO\_INCREMENT` |

| `libelle` | Libellé de la catégorie | `VARCHAR(100)` | `NOT NULL`, `UNIQUE` |

| `id` | Identifiant de l'activité | `INT` | Clé primaire, `AUTO\_INCREMENT` |

| `titre` | Nom public de l'activité | `VARCHAR(150)` | `NOT NULL` |

| `description` | Présentation détaillée | `TEXT` | `NOT NULL` |

| `date\_activite` | Date et heure de l'activité | `DATETIME` | `NOT NULL` |

| `lieu` | Salle ou lieu du rendez-vous | `VARCHAR(150)` | `NOT NULL` |

| `capacite` | Nombre maximal de participants | `INT` | `NOT NULL` (`> 0`) |

| `etat` | Statut (`ouverte` ou `annulee`) | `VARCHAR(20)` | `NOT NULL`, défaut `'ouverte'` |

| `date\_inscription` | Date de l'inscription | `DATETIME` | `NOT NULL`, défaut `CURRENT\_TIMESTAMP` |



\## 2. MCD et cardinalités



```text

\[ CATEGORIE ] --- 0,N --- ( Appartenir ) --- 1,1 --- \[ ACTIVITE ]

&nbsp;                                                       |    |

&nbsp;                          0,N --- ( Creer ) --- 1,1 ---+    |

&nbsp;                           |                                |

&nbsp;                           +-------- \[ COMPTE ] --- 0,N --- ( Inscrire : date\_inscription ) --- 0,N ---+





Dès que c'est enregistré dans `docs/schema\_donnees.md`, affiche-le à l'écran et appelle ton professeur pour qu'il valide votre schéma !

