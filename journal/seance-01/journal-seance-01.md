# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU002480 |
| **Nom et prénom** | Rajoelson Yoannah |
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Yoannah05/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☒ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|15:22 | 1 |Squelette liste.html complété, 3 équipements saisis | Confusion entre les balises `<main>` et `<section>` | Compréhension de leurs rôles respectifs et de leurs différences sémantiques |
|16:22 | 2 | formulaire.html complété |- | -|
| 17:05 | 3 | iintegration de bootstrap | - | - |
| 17:30 | 4 | test responsive et correction du debordement tableau | - | - |
| 17:40 | 5 | construction de detail.html à partir du maquette  | - | - |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` sert à creer une page web responsive, indique au navigateur comment dimensionner et afficher ta page sur l'écran de l'appareil. `thead` regroupe les en-têtes du tableau, tandis que `tbody` contient les données. Cette séparation améliore la structure sémantique et l'accessibilité

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` identifie un élément d'une manière unique dans une page HTML, `name`definit le nom d'un champ utilisé lors de l'envoie d'un formulaire. `name` servira à PHP pour récuperer les données envoyées par le formulaire.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie à 992px, la classe `navbar-expand-lg` commande ce seuil

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, Niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 3min, j'ai essayé avec container-fluid .me-md-3 
- **Prompt envoyé** : 	comment faire un Contenu centré dans un conteneur, marges verticales cohérentes avec boostrap seulement?
- **Réponse retenue** (résumé) : container : centre le contenu horizontalement et limite sa largeur. my-4 : ajoute des marges verticales (haut et bas).
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : documentation bootstrap dans space utilities, test dans les outils de développement.
- **Apprentissage** (une phrase, avec vos mots) : container pour centrer horizontelement et my-4 ajoute une marge top bottom de taille 4 (bootstrap 1.5rem)
### Échange n° 2

- **Partie / niveau** : Partie 3, Niveau 2
- **Essai seul avant le prompt** : 2min . Essaie avec text-center text-body-secondary
- **Prompt envoyé** : Pied de page	Texte discret, centré, séparé du contenu
- **Réponse retenue** : Discreet: text-body-secondary makes the text grey and small reduces its size. Centered: text-center. Separated from the content: border-top adds a line, and mt-4 adds space above it.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : test navigateur
- **Apprentissage** : border-top ajoute une ligne pour la separation, small pour la discretion et les marges mt-4 py-3 mb-0 pour une espace coherente

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
