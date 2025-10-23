<?php

/**
 * @OA\Info(
 *     title="Job Platform API",
 *     version="1.0.0",
 *     description="
 *         Cette API RESTful permet de gérer une plateforme de recherche d'emploi,
 *         incluant la création d'offres, la gestion des candidatures et l'administration
 *         des utilisateurs avec rôles et permissions.
 *
 *         ## Objectifs
 *         - Authentification sécurisée avec Laravel Sanctum
 *         - Gestion des rôles et permissions via Spatie Laravel Permission
 *         - Documentation complète avec Swagger
 *         - Endpoints pour candidats, employeurs et administrateurs
 *
 *         ## Rôles
 *         - **Candidat** : peut rechercher et postuler à des offres
 *         - **Employeur** : peut créer et gérer ses offres
 *         - **Administrateur** : peut gérer les utilisateurs, offres et permissions
 *
 *         ## Authentification
 *         Utilisez un token Bearer obtenu via l'endpoint `/api/login` :
 *         ```
 *         Authorization: Bearer {token}
 *         ```
 *
 *         ## Technologies
 *         - Laravel 10
 *         - Sanctum (auth)
 *         - Spatie Permissions (rôles & permissions)
 *         - Swagger (L5-Swagger)
 *     ",
 *     @OA\Contact(
 *         name="Support API Team",
 *         email="support@jobplatform.test"
 *     ),
 *     @OA\License(
 *         name="MIT License",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 *
 * @OA\Server(
 *     url="http://127.0.0.1:8000",
 *     description="Serveur local de développement"
 * )
 *
 * @OA\Server(
 *     url="https://api.jobplatform.test",
 *     description="Serveur de production"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Authentification par token Bearer. Utilisez le token généré après connexion."
 * )
 */
