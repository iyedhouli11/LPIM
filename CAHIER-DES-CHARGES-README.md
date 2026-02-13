# Cahier des Charges LPIM

## Compilation du document LaTeX

### Prérequis
- Installation LaTeX (MiKTeX, TeX Live, ou Overleaf)

### Étapes de compilation

1. **Copier le logo dans le dossier racine**
```bash
# Exécuter le script batch
copy-logo.bat
```

2. **Compiler le document**
```bash
# Avec pdflatex (3 fois pour table des matières)
pdflatex CAHIER-DES-CHARGES-LPIM.tex
pdflatex CAHIER-DES-CHARGES-LPIM.tex
pdflatex CAHIER-DES-CHARGES-LPIM.tex
```

3. **Avec Overleaf**
- Uploader `CAHIER-DES-CHARGES-LPIM.tex`
- Uploader `logo.png`
- Compiler automatiquement

### Structure du document

Le cahier des charges comprend:

1. **Présentation du Projet**
   - Contexte
   - Objectifs
   - Périmètre

2. **Besoins Fonctionnels**
   - Module Authentification
   - Module Administrateur
   - Module Professeur
   - Module Élève
   - Module Parent
   - Système de notifications
   - Génération de bulletins PDF

3. **Besoins Non Fonctionnels**
   - Performance
   - Sécurité
   - Ergonomie
   - Compatibilité
   - Fiabilité
   - Maintenabilité

4. **Architecture Technique**
   - Stack technologique
   - Architecture applicative
   - Base de données
   - Sécurité
   - Notifications
   - Génération PDF

5. **Design et Expérience Utilisateur**
   - Principes de design
   - Composants UI
   - Navigation
   - Responsive Design
   - Accessibilité

6. **Livrables**
   - Code source
   - Documentation
   - Formation
   - Scripts d'installation

7. **Planning et Phases**
   - Durée estimée: 8 semaines
   - Phases détaillées

8. **Critères d'Acceptation**
   - Critères fonctionnels
   - Critères non fonctionnels

9. **Maintenance et Support**
   - Support post-livraison
   - Maintenance évolutive
   - Formation continue

10. **Budget et Conditions**
    - Estimation budgétaire
    - Conditions de paiement
    - Modalités de collaboration

11. **Glossaire**
    - Termes techniques

12. **Annexes**
    - Comptes de démonstration
    - URLs
    - Commandes utiles
    - Contact

### Fichiers générés

Après compilation:
- `CAHIER-DES-CHARGES-LPIM.pdf` - Document final
- `CAHIER-DES-CHARGES-LPIM.aux` - Fichiers auxiliaires
- `CAHIER-DES-CHARGES-LPIM.log` - Log de compilation
- `CAHIER-DES-CHARGES-LPIM.toc` - Table des matières

### Nettoyage

Pour supprimer les fichiers temporaires:
```bash
del CAHIER-DES-CHARGES-LPIM.aux
del CAHIER-DES-CHARGES-LPIM.log
del CAHIER-DES-CHARGES-LPIM.toc
del CAHIER-DES-CHARGES-LPIM.out
```

---

**Note:** Ce document est conçu pour être professionnel et prêt à présenter au client.
