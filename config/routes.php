<?php
/**
 * Routes configuration.
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    // Utilise les routes de type dashed (par défaut)
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        // ✅ Redirection de la page d'accueil vers la page des statistiques
        $builder->connect('/', ['controller' => 'Stats', 'action' => 'index']);

        // 🌐 Route personnalisée pour la page publique des artistes
        $builder->connect('/artists', ['controller' => 'Artists', 'action' => 'index']);

        // Autres routes personnalisées utiles
        $builder->connect('/demande-ajout', ['controller' => 'Requests', 'action' => 'add']);
        $builder->connect('/admin/demandes', ['controller' => 'Requests', 'action' => 'index']);

        // Garde l'accès aux pages statiques si besoin
        $builder->connect('/pages/*', 'Pages::display');

        // Fallbacks pour toutes les autres routes classiques
        $builder->fallbacks();
    });
};
