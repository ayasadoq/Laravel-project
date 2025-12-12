@extends('layouts.mas')

@section('title', 'Paramètres')

@section('content')
    <div class="card">
        <h1>⚙️ Paramètres du Site</h1>
        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
            <thead>
                <tr style="background-color: var(--primary-red); color: white;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Option</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">État</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 1rem;">🔔 Notifications</td>
                    <td style="padding: 1rem; color: #22c55e; font-weight: 600;">✓ Activées</td>
                </tr>
                <tr style="background-color: #f9fafb;">
                    <td style="padding: 1rem;">🌙 Thème sombre</td>
                    <td style="padding: 1rem; color: #6b7280;">✗ Désactivé</td>
                </tr>
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 1rem;">📧 Mails de notification</td>
                    <td style="padding: 1rem; color: #22c55e; font-weight: 600;">✓ Activés</td>
                </tr>
                <tr style="background-color: #f9fafb;">
                    <td style="padding: 1rem;">🔒 Mode sécurisé</td>
                    <td style="padding: 1rem; color: #22c55e; font-weight: 600;">✓ Activé</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
@endsection