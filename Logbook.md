# Logbook — PayFlow

Une ligne par jour, écrite en bloc D (10 min, sans exception). Scores notés de 0 à 5, sans gentillesse.

| Date | Scores | Blocages | À retester demain |
|---|---|---|---|
| Mar 15/12 (J0) | PHP ?/5 · Framework ?/5 · PostgreSQL ?/5 · Redis ?/5 · Node/TS ?/5 · Docker ?/5 · CI/CD ?/5 · K8s/AWS/IaC ?/5 | PHP 3/5 · Framework 4/5 · PostgreSQL 2/5 · Redis 2/5 · Node/TS 2/5 · Docker 5/5 · CI/CD 3/5 · K8s/AWS/IaC 2/5  | |


## Audit J0 : seuils de réussite (45 min par axe)

| Axe | Épreuve | Seuil |
|---|---|---|
| PHP moderne | Mini-service REST sans framework : routage, validation, tests, typage strict et exceptions | Service qui tourne, 5 tests verts |
| Framework | Ressource CRUD complète : migration, validation, policy, test fonctionnel | CRUD testé en moins de 45 min |
| PostgreSQL | 5 requêtes (jointures, agrégats, window functions) sur pgexercises | 4/5 sans documentation |
| Redis | Cache-aside avec TTL et invalidation cohérente avec la base | Schéma écrit et justifié en moins de 30 min |
| Node / TypeScript | Consumer typé strict : lecture de file, erreurs, tentatives | Compile en strict sans erreur |
| Docker | Image multi-stage, utilisateur non-root, healthcheck | Image < 250 Mo, healthcheck OK |
| CI/CD | Workflow GitHub Actions : lint, tests, image poussée en registre | Workflow vert en moins de 45 min |
| K8s / AWS / IaC | Le compose déployé sur kind avec probes et rolling update | Déploiement sans coupure démontré |

Règle de dosage : un axe à 1/5 prend une heure par jour à un domaine à 4/5, dans la semaine concernée, jamais au-delà et jamais sur le sommeil.
