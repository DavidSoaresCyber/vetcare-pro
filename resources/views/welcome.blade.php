@extends('layouts.app')

@section('title', 'VetCare Pro | Painel inicial')

@section('content')
    <section class="welcome-hero">
        <div class="hero-copy">
            <span class="eyebrow">PAINEL DE CONTROLE</span>
            <h1>Gestão inteligente para<br><span>cuidar melhor.</span></h1>
            <p>Organize as informações da clínica, acompanhe os pacientes e mantenha a rotina veterinária em ordem.</p>
            <div class="hero-note"><span class="status-dot"></span> Sistema de gestão da clínica</div>
        </div>
        <div class="hero-symbol" aria-hidden="true">
            <div class="symbol-circle">🐾</div>
            <span class="symbol-plus">✚</span>
        </div>
    </section>

    <section class="modules-section">
        <div class="section-heading">
            <div>
                <span class="eyebrow">ACESSO RÁPIDO</span>
                <h2>O que deseja gerenciar?</h2>
            </div>
            <span class="module-count">05 módulos</span>
        </div>

        <div class="module-grid">
            <a href="{{ route('tutors.index') }}" class="module-card">
                <span class="module-icon icon-blue">👥</span>
                <span class="module-text"><strong>Tutores</strong><small>Cadastro e informações dos responsáveis</small></span>
                <span class="module-arrow">→</span>
            </a>
            <a href="{{ route('pets.index') }}" class="module-card">
                <span class="module-icon icon-green">🐾</span>
                <span class="module-text"><strong>Animais</strong><small>Cadastro e acompanhamento dos pets</small></span>
                <span class="module-arrow">→</span>
            </a>
            <a href="{{ route('veterinarios.index') }}" class="module-card">
                <span class="module-icon icon-purple">🩺</span>
                <span class="module-text"><strong>Veterinários</strong><small>Equipe e profissionais da clínica</small></span>
                <span class="module-arrow">→</span>
            </a>
            <a href="{{ route('doencas.index') }}" class="module-card">
                <span class="module-icon icon-orange">🧬</span>
                <span class="module-text"><strong>Doenças</strong><small>Registro de condições e diagnósticos</small></span>
                <span class="module-arrow">→</span>
            </a>
            <a href="{{ route('consultas.index') }}" class="module-card module-card-wide">
                <span class="module-icon icon-teal">📅</span>
                <span class="module-text"><strong>Consultas</strong><small>Histórico e informações dos atendimentos</small></span>
                <span class="module-arrow">→</span>
            </a>
        </div>
    </section>
@endsection
