@extends('layouts.app')

@section('title', 'Inicio')

@push('styles')
<style>
    .hero {
        background: linear-gradient(135deg, #1e3a5f 0%, #27496d 100%);
        color: #fff;
        border-radius: 12px;
        padding: 3rem 2.5rem;
        margin-bottom: 2rem;
        text-align: center;
    }
    .hero h1 {
        font-size: 2.4rem;
        margin-bottom: 0.75rem;
    }
    .hero p {
        font-size: 1.1rem;
        color: #cdd5e0;
        max-width: 600px;
        margin: 0 auto;
    }
    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }
    .card {
        background: #fff;
        border-radius: 10px;
        padding: 1.75rem;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: transform 0.2s;
    }
    .card:hover { transform: translateY(-4px); }
    .card .icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
    .card h3 { color: #1e3a5f; margin-bottom: 0.4rem; }
    .card p { color: #666; font-size: 0.9rem; }
</style>
@endpush

@section('content')
<div class="hero">
    <h1>Bienvenido a FinanzApp</h1>
    <p>Tu sistema personal de gestión financiera. Registra ingresos, controla gastos y visualiza reportes claros.</p>
</div>

<div class="cards">
    <div class="card">
        <div class="icon">&#128200;</div>
        <h3>Ingresos</h3>
        <p>Registra y consulta todas tus fuentes de ingresos mensuales.</p>
    </div>
    <div class="card">
        <div class="icon">&#128179;</div>
        <h3>Gastos</h3>
        <p>Lleva un control detallado de todos tus gastos y egresos.</p>
    </div>
    <div class="card">
        <div class="icon">&#128202;</div>
        <h3>Reportes</h3>
        <p>Visualiza reportes con balances y análisis financiero.</p>
    </div>
</div>
@endsection
