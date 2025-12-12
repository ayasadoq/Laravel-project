@extends('layouts.mas')

@section('title', $titre)

@section('content')
    <div class="card">
        <h1>{{ $titre }}</h1>
        <p style="font-size: 1.1rem; line-height: 1.8; color: #4b5563; margin-bottom: 1.5rem;">
            Bienvenue sur la plateforme SADOQAYA-ISIC2 ! Un système de gestion moderne et intuitif.
        </p>
    </div>

    <div class="card">
        <h3>📋 Utilisateurs Enregistrés</h3>
        <ul style="list-style-type: none; padding-left: 0;">
            @foreach($users as $user)
                <li style="padding: 0.75rem; border-bottom: 1px solid #e5e7eb; display: flex; align-items: center;">
                    <span style="color: var(--primary-red); margin-right: 0.5rem; font-weight: bold;">✓</span>
                    {{ $user }}
                </li>
            @endforeach
        </ul>
    </div>

    <div class="card">
        <h3>📢 Notifications</h3>
        @foreach($messages as $message)
            <x-alert :type="$message['type']">
                {{ $message['text'] }}
            </x-alert>
        @endforeach
    </div>
@endsection