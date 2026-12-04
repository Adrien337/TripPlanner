# QCM PHP Avancé — Entraînement

- **Consignes :** Ce questionnaire comporte **20 questions** à choix multiples. Pour chaque question, cochez **une seule réponse** en remplaçant `[ ]` par `[x]`.
- **Rappel :** Aucun outil d'intelligence artificielle ni aucune messagerie n'est autorisé.

---

### 1. Quel mot-clé PHP permet de déclencher manuellement une exception dans un programme ?

- [ ] A. `raise` <!-- Ça, c'est Python -->
- [ ] B. `trigger`
- [ ] C. `catch`
- [x] D. `throw`

---

### 2. En POO, quel est le rôle principal des méthodes *getter* et *setter* associées à une propriété `private` ?

- [ ] A. Remplacer le constructeur de la classe
- [ ] B. Supprimer automatiquement les objets en fin de script
- [x] C. Contrôler l'accès en lecture et valider les données avant de modifier la propriété
- [ ] D. Rendre la propriété accessible sans instancier la classe

---

### 3. Dans une structure `try { ... } catch (Exception $e) { ... }`, que se passe-t-il si une exception est levée dans le bloc `try` ?

- [x] A. L'exécution du bloc `try` s'interrompt immédiatement et le programme passe dans le bloc `catch`
- [ ] B. Le reste du bloc `try` continue de s'exécuter normalement avant d'entrer dans le `catch`
- [ ] C. Le bloc `catch` est ignoré et PHP continue à la ligne suivante
- [ ] D. Le script redémarre depuis le début du bloc `try`

---

### 4. Dans un bloc `catch (Exception $e)`, quelle méthode permet de récupérer le texte du message d'erreur de l'exception ?

- [x] A. `$e->getMessage()`
- [ ] B. `$e->getText()`
- [ ] C. `$e->message()`
- [ ] D. `$e->getError()`

---

### 5. Quelle affirmation est vraie concernant une classe déclarée `abstract` en PHP ?

- [ ] A. Elle ne peut contenir aucune méthode implémentée
- [ ] B. Elle ne peut pas posséder de constructeur
- [ ] C. Toutes ses propriétés doivent obligatoirement être `private`
- [x] D. Elle ne peut pas être instanciée directement avec `new`

---

### 6. Dans une classe parente, une propriété déclarée `protected` est accessible :

- [ ] A. Uniquement dans la classe parente elle-même
- [ ] B. Depuis n'importe quel fichier du projet
- [x] C. Dans la classe parente et dans toutes ses classes filles
- [ ] D. Uniquement via des méthodes statiques

---

### 7. Dans un modèle PHP, que signifie la déclaration `class Trip extends Database` ?

- [ ] A. La classe `Database` hérite des méthodes de `Trip`
- [x] B. La classe `Trip` hérite des propriétés (`public`/`protected`) et méthodes de `Database`
- [ ] C. La classe `Trip` remplace et supprime la classe `Database`
- [ ] D. Les deux classes ne peuvent plus utiliser de constructeur

---

### 8. À quel moment la méthode magique `__construct()` d'une classe PHP est-elle exécutée automatiquement ?

- [ ] A. Lorsque l'objet est détruit en fin de script
- [ ] B. Uniquement lorsqu'on appelle une méthode statique
- [x] C. Lors de l'instanciation d'un nouvel objet avec le mot-clé `new`
- [ ] D. À chaque fois qu'on modifie une propriété de l'objet

---

### 9. Dans une application MVC en PHP, quel est le rôle principal du fichier routeur (ex. `router.php`) ?

- [x] A. Analyser l'URL demandée pour charger le contrôleur correspondant (ou une page 404 si la route n'existe pas)
- [ ] B. Exécuter directement les requêtes SQL `INSERT` et `UPDATE`
- [ ] C. Générer les feuilles de style CSS de l'application
- [ ] D. Chiffrer les mots de passe des utilisateurs

---

### 10. Dans une architecture MVC bien structurée, pourquoi évite-t-on d'écrire des requêtes SQL directement dans une vue ?

- [ ] A. Parce que PHP interdit d'utiliser PDO dans un fichier contenant du HTML
- [x] B. Pour respecter la séparation des responsabilités et faciliter la maintenance du code
- [ ] C. Parce que les requêtes SQL dans une vue sont exécutées deux fois
- [ ] D. Pour réduire la taille des feuilles de style CSS

---

### 11. Après le traitement réussi d'un formulaire en méthode `POST` (ajout ou modification), quelle fonction PHP utilise-t-on classiquement pour rediriger l'utilisateur vers une autre page ?

- [ ] A. `redirect('Location: ...')`
- [ ] B. `http_go('...')`
- [ ] C. `route_to('...')`
- [x] D. `header('Location: ...')`

---

### 12. Quelle fonction PHP est recommandée pour échapper les caractères spéciaux HTML avant d'afficher une donnée saisie par un utilisateur dans une vue (protection contre les failles XSS) ?

- [ ] A. `addslashes()`
- [x] B. `htmlspecialchars()`
- [ ] C. `md5()`
- [ ] D. `trim()`

---

### 13. Quel est le principal avantage sécuritaire des requêtes préparées avec PDO ?

- [ ] A. Elles protègent efficacement contre les injections SQL
- [x] B. Elles chiffrent automatiquement la base de données
- [ ] C. Elles empêchent les attaques par déni de service (DDoS)
- [ ] D. Elles évitent d'avoir à créer des clés étrangères

---

### 14. Lorsqu'on lie un paramètre avec `bindValue()` dans une requête préparée PDO, quelle constante indique que la valeur passée est un entier (ex. un `id` ou un `budget`) ?

- [ ] A. `PDO::PARAM_NUM`
- [x] B. `PDO::PARAM_STR`
- [ ] C. `PDO::PARAM_INT`
- [ ] D. `PDO::PARAM_FLOAT`

---

### 15. Quelle est la différence principale entre `$stmt->fetch()` et `$stmt->fetchAll()` sur un objet `PDOStatement` ?

- [ ] A. `fetch()` fonctionne uniquement avec `SELECT`, tandis que `fetchAll()` fonctionne avec `INSERT`
- [x] B. `fetch()` récupère une seule ligne de résultat, tandis que `fetchAll()` récupère toutes les lignes restantes dans un tableau
- [ ] C. `fetch()` retourne toujours un objet, tandis que `fetchAll()` retourne une chaîne JSON
- [ ] D. Il n'y a aucune différence, ce sont deux alias identiques

---

### 16. Quelle fonction PHP doit-on utiliser pour hacher un mot de passe de manière sécurisée avant de l'enregistrer en base de données ?

- [ ] A. `md5()`
- [ ] B. `base64_encode()`
- [ ] C. `htmlspecialchars()`
- [x] D. `password_hash()`

---

### 17. Dans un système de vues MVC utilisant un layout / template (ex. `default.php`), à quoi sert principalement la temporisation de sortie (`ob_start()` / `ob_get_clean()`) ?

- [ ] A. À compresser les images PNG avant l'affichage
- [ ] B. À sauvegarder automatiquement les formulaires dans la base de données
- [x] C. À capturer le rendu HTML d'une vue dans une variable (ex. `$content`) pour l'injecter ensuite dans le layout
- [ ] D. À exécuter du code JavaScript côté serveur

---

### 18. En PHP, quel mot-clé permet d'importer une classe définie dans un autre espace de noms (namespace) afin de l'utiliser sans écrire son chemin complet à chaque fois ?

- [x] A. `use`
- [ ] B. `import`
- [ ] C. `include_ns`
- [ ] D. `from`

---

### 19. Quelle fonction native de PHP permet d'enregistrer une fonction d'autoloading qui chargera automatiquement les fichiers de classes lorsqu'elles sont utilisées ?

- [x] A. `auto_require()`
- [ ] B. `include_class()`
- [ ] C. `load_namespace()`
- [ ] D. `spl_autoload_register()`

---

### 20. En PHP orienté objet, que représente la pseudo-variable `$this` à l'intérieur d'une méthode d'une classe ?

- [ ] A. La classe parente uniquement
- [x] B. L'instance courante (l'objet actuel) sur laquelle la méthode a été appelée
- [ ] C. Le tableau global `$_POST`
- [ ] D. Le fichier PHP actuellement exécuté
