@extends('layouts.mas')

@section('title', 'Mon Profil')

@section('content')
    <div class="card">
        <h1>👤 Mon Profil Utilisateur</h1>
        <div style="background-color: #f3f4f6; padding: 1.5rem; border-radius: 8px; margin-top: 1rem;">
            <ul style="list-style-type: none; padding: 0;">
                <li style="padding: 0.75rem 0; display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb;">
                    <strong style="color: var(--primary-red);">Nom :</strong>
                    <span>Sadoq Aya</span>
                </li>
                <li style="padding: 0.75rem 0; display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb;">
                    <strong style="color: var(--primary-red);">Email :</strong>
                    <span>sadoq.aya@example.com</span>
                </li>
                <li style="padding: 0.75rem 0; display: flex; justify-content: space-between;">
                    <strong style="color: var(--primary-red);">Statut :</strong>
                    <span style="color: #22c55e; font-weight: 600;">🟢 En ligne</span>
                </li>
            </ul>
        </div>
    </div>
@endsection