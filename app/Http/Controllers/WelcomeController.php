<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class WelcomeController extends Controller
{
   /**
     * Display the welcome page
     *
     * @return View
     */
    public function index():View{
        $features=[
        [
            'icon' => 'fas fa-robot',
            'title' => 'Assistant Intelligent',
            'description' => 'Génération automatique de scénarios de test à partir d\'objectifs fonctionnels simples'
        ],

        [
            'icon' => 'fas fa-users',
            'title' => 'Collaboration',
            'description' => 'Travaillez en équipe sur vos campagnes de test avec un historique complet'
        ],
        [
            'icon' => 'fas fa-chart-line',
            'title' => 'Rapports Avancés',
            'description' => 'Exportez vos cas de test en PDF ou Excel avec des statistiques détaillées'
        ],
        [
            'icon' => 'fas fa-shield-alt',
            'title' => 'Tests de Sécurité',
            'description' => 'Suggestions automatiques pour les tests de sécurité et validations'
        ],
        [
            'icon' => 'fas fa-project-diagram',
            'title' => 'Gestion de Projets',
            'description' => 'Organisez vos tests par projet et module fonctionnel'
        ],
        [
            'icon' => 'fas fa-graduation-cap',
            'title' => 'Approche Pédagogique',
            'description' => 'Parfait pour les testeurs débutants avec des suggestions intelligentes'
        ]
    ];
        $stats = [
            ['number' => '100+', 'label' => 'Scénarios générés'],
            ['number' => '20+', 'label' => 'Équipes actives'],
            ['number' => '99%', 'label' => 'Satisfaction client'],
            ['number' => '24/24', 'label' => 'Support disponible']
        ];   
    return view('welcome', compact('features', 'stats'));

    }
}
