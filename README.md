# PayFlow — Problème n°1 (énoncé intégral)

> Source : *Programme d'entraînement — périmètre intégral, Backend PHP & DevOps*, chapitre 7.
> Fil rouge du 15 décembre 2026 au 31 janvier 2027.

Voici le problème d'entrée du programme : une plateforme de facturation multi-tenant qui combine tout ce qu'un test de recrutement backend et DevOps peut te demander. Il se pratique en deux modes : le **mode fil rouge**, qui traverse les sept semaines du programme par incréments hebdomadaires vérifiables ; et le **mode take-home** de 48 à 72 heures, qui est une découpe du même problème (modules 1 à 3 plus la CI) pour un rendu en profondeur plutôt qu'en surface. Rien n'a été retiré : ni module, ni contrainte, ni extension.

## Démarrage

```bash
composer install
composer test        # PHPUnit
```

Le journal quotidien est dans [`Logbook.md`](Logbook.md).

---

## 7.1 Contexte et chiffres clés

PayFlow est une plateforme SaaS de facturation d'abonnements, multi-tenant, en deux services :

- le **cœur de facturation** en PHP 8.3+ (framework au choix) ;
- un **service de webhooks** en Node 20/22, TypeScript strict.

Hypothèses de charge :

| Indicateur | Valeur |
|---|---|
| Tenants | 3 000 |
| Pic API | 400 requêtes/s |
| Factures | 1 million par mois |
| Lot de facturation mensuel | 30 000 factures en une nuit |

Ces chiffres reviennent dans les entretiens de system design de la semaine 5 : estimer les volumes avant de dessiner.

## 7.2 Module 1 : moteur de facturation (PHP)

- **Cycle de vie des abonnements** : création, changement de plan au prorata (au jour, en centimes, sans flottants : BCMath obligatoire), résiliation effective en fin de période.
- **Multi-devise** (EUR, USD, CHF au minimum) : montants entiers en centimes, conversion par table de taux datée, jamais de flottant.
- **Idempotence** : toute mutation accepte un en-tête `Idempotency-Key`. Rejouer la requête renvoie la réponse originale, sans réexécution.
- **Ledger en partie double** : chaque événement financier écrit au moins deux lignes équilibrées (débit / crédit). Le total du ledger doit toujours être nul, ce qu'un test vérifie.
- **Dunning** : une facture impayée est retentée à J0, J3, J7 et J14 (backoff exponentiel entre tentatives), puis suspendue. Chaque tentative passe par une file avec journalisation.

## 7.3 Module 2 : API et webhooks (PHP + Node/TS)

- **API REST** : pagination par keyset (pas d'offset), filtres, tri stable ; codes et enveloppes d'erreur cohérents ; contrat OpenAPI 3 généré et à jour.
- **Événements sortants** : chaque facture émise, payée ou en échec émet un webhook signé HMAC-SHA256, avec horodatage anti-rejeu (fenêtre de 5 min).
- **Service Node/TS** : reçoit et vérifie les signatures, persiste, accuse réception. Ses propres tentatives utilisent un backoff exponentiel et une file morte après 5 échecs.
- **Authentification** : les clients utilisent des clés d'API hachées ; de service à service, OAuth2 client credentials ; rotation des secrets documentée.

## 7.4 Module 3 : PostgreSQL, volumes et performance

- **Schéma** : `tenants`, `customers`, `plans`, `subscriptions`, `invoices`, `invoice_lines`, `ledger_entries`, `webhook_events`, `outbox` ; script d'import de 100 000 factures, écrit par toi-même.
- **Trois requêtes à optimiser sous seuil**, `EXPLAIN ANALYZE` annexé :
  | Requête | Seuil |
  |---|---|
  | Relevé du tenant (top factures) | < 20 ms |
  | Chiffre d'affaires mensuel par devise | < 150 ms |
  | Impayés par tranche d'ancienneté | < 80 ms |
- **Outbox transactionnel** : les webhooks sont écrits dans la même transaction que la facture, puis publiés par un worker. Justifier ce choix plutôt que l'écriture directe.
- **Concurrence** : verrou pessimiste sur les écritures du ledger (`SELECT … FOR UPDATE`), file de jobs en `SKIP LOCKED`. Tester les deux comportements.

## 7.5 Module 4 : Redis (idempotence, verrous, limitation)

- **Idempotence** : clé et réponse stockées 24 h. Comportement défini si la clé réapparaît avec un corps différent : erreur 422, pas de réexécution.
- **Verrou distribué** : `SET NX PX` avec valeur unique, libéré seulement par son détenteur. Il protège le déclenchement du cron de facturation.
- **Limitation** : 100 requêtes/min/tenant, token bucket ; réponse 429 avec les en-têtes corrects.
- **Cache** : lectures chaudes avec TTL de 60 s, invalidation à l'écriture. Écrire la politique d'invalidation et une ligne sur le risque de lecture périmée.

## 7.6 Module 5 : DevOps (Docker, CI, Kubernetes, Terraform)

- **Docker** : images multi-stage, utilisateur non-root, healthcheck ; compose de développement avec PostgreSQL, Redis, Elasticsearch et les deux services.
- **CI GitHub Actions** : matrice PHP/Node, PSR-12, PHPStan niveau 8, tests avec couverture de 80 % sur le domaine, Infection avec seuil, image construite et poussée en registre, scan trivy bloquant.
- **Kubernetes** : manifests ou Helm sur kind ; probes liveness et readiness, HPA à 70 % de CPU, requests et limits, ConfigMap et Secret ; démonstration d'une mise à jour sans coupure.
- **Terraform** : module réseau AWS (VPC, deux zones, sous-réseaux public et privé), RDS PostgreSQL, ElastiCache, IAM au moindre privilège ; plan applicable et estimation du coût mensuel.
- **Elasticsearch** : index de recherche des factures, synchronisé depuis l'outbox. Documenter la consistance éventuelle acceptée.

## 7.7 Module 6 : observabilité et qualité

- **Logs** structurés JSON avec correlation ID propagé entre les deux services ; test de bout en bout du suivi d'une requête.
- **Métriques Prometheus** : histogrammes de latence par endpoint, taux d'erreur, profondeur de la file de webhooks, durée des jobs de facturation.
- **SLO** : p95 < 250 ms et disponibilité de 99,5 % ; une règle d'alerte en burn rate ; un dashboard Grafana lisible en 10 secondes.
- **Documents** : README d'architecture avec schéma, deux ADR (framework choisi ; outbox contre double écriture), runbook d'un paiement en échec, guide de démarrage en cinq commandes.

## 7.8 Extensions mode chaos et règle d'honnêteté

Une fois la base verticale et fiable, les extensions distinguent un bon candidat d'un candidat senior :

- testcontainers pour des tests d'intégration réellement isolés ;
- k6 à 400 req/s avec seuils automatiques sur le p95 ;
- injection de pannes (tuer un pod, couper Redis), et la démo qui survit.

Elles sont programmées le **jeudi 28 janvier**, au moins trois sur cinq.

**Règle d'honnêteté** : toute fonctionnalité non terminée est déclarée dans ce README, avec l'explication de l'arbitrage. Un recruteur pardonne un périmètre assumé ; il ne pardonne pas un mensonge découvert dans le code.

## 7.9 Jalons datés du fil rouge

| Sem. | Jalon PayFlow attendu en fin de semaine |
|---|---|
| S1 (15–20 déc) | Dépôt initialisé, environnement compose (PHP-FPM, nginx, PostgreSQL, Redis), CI minimale lint + tests, premier endpoint `/health` ; API v1 : customers, plans, subscriptions avec validation, migrations et tests fonctionnels, couverture du domaine > 70 % |
| S2 (22–27 déc) | Volume : 100 000 factures importées, les 3 requêtes sous leur seuil de latence, EXPLAIN annexé, cache Redis avec invalidation ; spec OpenAPI 3 à jour des deux services ; service Node/TS de webhooks opérationnel (HMAC, OAuth2 inter-services) |
| S3 (29 déc–3 jan) | CI industrielle : matrice PHP/Node, PHPStan niveau 8, Infection, image multi-stage poussée en registre avec scan trivy ; chart Helm/kustomize sur kind : probes, HPA, rolling update sans coupure démontrée par un test de charge léger |
| S4 (5–10 jan) | Modules Terraform du réseau AWS (VPC, deux zones, RDS, ElastiCache, IAM), plan applicable et estimation de coût ; observabilité complète : logs JSON avec correlation ID, métriques Prometheus, dashboard Grafana, SLO p95 < 250 ms avec alerte burn rate, runbook, deux ADR |
| S5 (12–17 jan) | Quatre schémas de system design et fiches recto-verso de motifs ; banque de 200 questions épuisée ; paquets Anki créés à partir du logbook |
| S6 (19–24 jan) | Dépôt GitHub présentable : README de soutenance, releases, vidéo de démo de 5 min ; CV relu par une personne du métier ; trois simulations débriefées |
| S7 (26–31 jan) | Take-home blanc rendu et auto-noté sur la grille de 100 points ; au moins trois extensions chaos sur cinq ; audit final à 4/5 sur les huit axes ; définition of ready complète |

---

## Fonctionnalités non terminées (règle d'honnêteté)

_Aucune pour l'instant : le dépôt vient d'être initialisé (15 décembre 2026)._
