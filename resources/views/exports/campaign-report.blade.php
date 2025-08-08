{{-- resources/views/exports/campaign-report.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de Campagne - {{ $campaign->name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #007bff;
            font-size: 24px;
            margin: 0 0 10px 0;
        }
        
        .header .subtitle {
            font-size: 14px;
            color: #666;
        }
        
        .info-section {
            margin-bottom: 25px;
        }
        
        .section-title {
            background-color: #f8f9fa;
            padding: 8px 12px;
            border-left: 4px solid #007bff;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .info-grid {
            display: table;
            width: 100%;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            font-weight: bold;
            padding: 5px 15px 5px 0;
            width: 150px;
        }
        
        .info-value {
            display: table-cell;
            padding: 5px 0;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .stats-row {
            display: table-row;
        }
        
        .stats-cell {
            display: table-cell;
            text-align: center;
            padding: 10px;
            border: 1px solid #dee2e6;
            background-color: #f8f9fa;
        }
        
        .stats-number {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
        }
        
        .stats-label {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }
        
        .status-badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .status-planned { background-color: #17a2b8; color: white; }
        .status-in_progress { background-color: #ffc107; color: #212529; }
        .status-completed { background-color: #28a745; color: white; }
        .status-cancelled { background-color: #dc3545; color: white; }
        
        .execution-passed { color: #28a745; }
        .execution-failed { color: #dc3545; }
        .execution-blocked { color: #ffc107; }
        .execution-skipped { color: #6c757d; }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .table th,
        .table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
        }
        
        .table th {
            background-color: #e9ecef;
            font-weight: bold;
            font-size: 11px;
        }
        
        .table td {
            font-size: 10px;
        }
        
        .progress-bar {
            width: 100%;
            height: 20px;
            background-color: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background-color: #28a745;
            text-align: center;
            line-height: 20px;
            color: white;
            font-size: 10px;
            font-weight: bold;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .footer {
            position: fixed;
            bottom: 30px;
            left: 20px;
            right: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }
        
        .bug-severity-critical { color: #dc3545; font-weight: bold; }
        .bug-severity-high { color: #fd7e14; }
        .bug-severity-medium { color: #ffc107; }
        .bug-severity-low { color: #28a745; }
    </style>
</head>
<body>
    {{-- En-tête du rapport --}}
    <div class="header">
        <h1>Rapport de Campagne de Test</h1>
        <div class="subtitle">{{ $campaign->name }}</div>
        <div class="subtitle">Généré le {{ $exportDate->format('d/m/Y à H:i') }}</div>
    </div>

    {{-- Informations générales --}}
    <div class="info-section">
        <div class="section-title">Informations Générales</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nom de la campagne :</div>
                <div class="info-value">{{ $campaign->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Projet :</div>
                <div class="info-value">{{ $campaign->project->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Créé par :</div>
                <div class="info-value">{{ $campaign->creator->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Statut :</div>
                <div class="info-value">
                    <span class="status-badge status-{{ $campaign->status }}">
                        {{ $campaign->getStatusName() }}
                    </span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Date de début :</div>
                <div class="info-value">{{ $campaign->start_date?->format('d/m/Y') ?? 'Non définie' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Date de fin :</div>
                <div class="info-value">{{ $campaign->end_date?->format('d/m/Y') ?? 'Non définie' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Durée effective :</div>
                <div class="info-value">{{ $campaign->duration ? $campaign->duration . ' jours' : 'N/A' }}</div>
            </div>
        </div>
        
        @if($campaign->description)
        <div style="margin-top: 15px;">
            <strong>Description :</strong><br>
            {{ $campaign->description }}
        </div>
        @endif
    </div>

    {{-- Statistiques globales --}}
    <div class="info-section">
        <div class="section-title">Résultats Globaux</div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-number">{{ $results['total_test_cases'] }}</div>
                    <div class="stats-label">Cas de test total</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-number">{{ $results['executed'] }}</div>
                    <div class="stats-label">Exécutés</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-number">{{ $results['completion_rate'] }}%</div>
                    <div class="stats-label">Taux de couverture</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-number">{{ $results['success_rate'] }}%</div>
                    <div class="stats-label">Taux de réussite</div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-number execution-passed">{{ $results['passed'] }}</div>
                    <div class="stats-label">Passés</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-number execution-failed">{{ $results['failed'] }}</div>
                    <div class="stats-label">Échoués</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-number execution-blocked">{{ $results['blocked'] }}</div>
                    <div class="stats-label">Bloqués</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-number execution-skipped">{{ $results['skipped'] }}</div>
                    <div class="stats-label">Ignorés</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Détails par scénario --}}
    @if(!empty($scenarioStats))
    <div class="info-section">
        <div class="section-title">Détails par Scénario</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Scénario</th>
                    <th>Total</th>
                    <th>Exécutés</th>
                    <th>Passés</th>
                    <th>Échoués</th>
                    <th>Bloqués</th>
                    <th>Taux</th>
                </tr>
            </thead>
            <tbody>
                @foreach($scenarioStats as $stats)
                <tr>
                    <td>{{ $stats['scenario']->title }}</td>
                    <td>{{ $stats['total_test_cases'] }}</td>
                    <td>{{ $stats['executed'] }}</td>
                    <td class="execution-passed">{{ $stats['passed'] }}</td>
                    <td class="execution-failed">{{ $stats['failed'] }}</td>
                    <td class="execution-blocked">{{ $stats['blocked'] }}</td>
                    <td>
                        @if($stats['total_test_cases'] > 0)
                            {{ round(($stats['executed'] / $stats['total_test_cases']) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- Performance des testeurs --}}
    @if(!empty($testerStats))
    <div class="info-section page-break">
        <div class="section-title">Performance des Testeurs</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Testeur</th>
                    <th>Total Exécutions</th>
                    <th>Passés</th>
                    <th>Échoués</th>
                    <th>Bloqués</th>
                    <th>Taux de Réussite</th>
                    <th>Scénarios Testés</th>
                </tr>
            </thead>
            <tbody>
                @foreach($testerStats as $stats)
                <tr>
                    <td>{{ $stats['tester']->name }}</td>
                    <td>{{ $stats['total_executed'] }}</td>
                    <td class="execution-passed">{{ $stats['passed'] }}</td>
                    <td class="execution-failed">{{ $stats['failed'] }}</td>
                    <td class="execution-blocked">{{ $stats['blocked'] }}</td>
                    <td>
                        @if($stats['total_executed'] > 0)
                            {{ round(($stats['passed'] / $stats['total_executed']) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </td>
                    <td>{{ count($stats['scenarios']) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- Bugs détectés --}}
    @if($bugs->count() > 0)
    <div class="info-section">
        <div class="section-title">Bugs Détectés ({{ $bugs->count() }})</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Sévérité</th>
                    <th>Statut</th>
                    <th>Scénario</th>
                    <th>Rapporté par</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bugs->take(20) as $bug)
                <tr>
                    <td>{{ $bug->title }}</td>
                    <td>
                        <span class="bug-severity-{{ $bug->severity }}">
                            {{ ucfirst($bug->severity) }}
                        </span>
                    </td>
                    <td>{{ ucfirst($bug->status) }}</td>
                    <td>{{ $bug->scenario->title ?? 'N/A' }}</td>
                    <td>{{ $bug->reporter->name }}</td>
                    <td>{{ $bug->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
                @if($bugs->count() > 20)
                <tr>
                    <td colspan="6" style="text-align: center; font-style: italic;">
                        ... et {{ $bugs->count() - 20 }} autres bugs
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    @endif

    {{-- Exécutions récentes --}}
    @if($executions->count() > 0)
    <div class="info-section page-break">
        <div class="section-title">Dernières Exécutions</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Cas de Test</th>
                    <th>Scénario</th>
                    <th>Statut</th>
                    <th>Exécuté par</th>
                    <th>Date</th>
                    <th>Durée</th>
                </tr>
            </thead>
            <tbody>
                @foreach($executions->take(25) as $execution)
                <tr>
                    <td>{{ $execution->testCase->title }}</td>
                    <td>{{ $execution->testCase->scenario->title }}</td>
                    <td>
                        <span class="execution-{{ $execution->status }}">
                            {{ ucfirst($execution->status) }}
                        </span>
                    </td>
                    <td>{{ $execution->executor->name }}</td>
                    <td>{{ $execution->executed_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $execution->execution_time ? $execution->execution_time . ' min' : 'N/A' }}</td>
                </tr>
                @endforeach
                @if($executions->count() > 25)
                <tr>
                    <td colspan="6" style="text-align: center; font-style: italic;">
                        ... et {{ $executions->count() - 25 }} autres exécutions
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    @endif

    {{-- Pied de page --}}
    <div class="footer">
        <div>Rapport généré automatiquement - {{ config('app.name') }}</div>
        <div>{{ $exportDate->format('d/m/Y à H:i') }}</div>
    </div>
</body>
</html>