@extends('layouts.app')

@section('title', 'Gastos')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
        color: #fff;
        border-radius: 12px;
        padding: 2rem 2.5rem;
        margin-bottom: 2rem;
    }
    .page-header h1 { font-size: 2rem; margin-bottom: 0.4rem; }
    .page-header p { opacity: 0.85; }

    .summary-bar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }
    .summary-card {
        background: #fff;
        border-radius: 10px;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        border-left: 5px solid #e74c3c;
    }
    .summary-card .label { font-size: 0.8rem; color: #888; text-transform: uppercase; letter-spacing: 1px; }
    .summary-card .value { font-size: 1.7rem; font-weight: 700; color: #c0392b; margin-top: 0.25rem; }

    .expenses-table {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        overflow: hidden;
    }
    .expenses-table h2 {
        padding: 1.25rem 1.5rem;
        font-size: 1.1rem;
        color: #1e3a5f;
        border-bottom: 1px solid #eee;
    }
    table { width: 100%; border-collapse: collapse; }
    thead { background-color: #f8f9fa; }
    th, td { padding: 0.9rem 1.5rem; text-align: left; font-size: 0.9rem; border-bottom: 1px solid #f0f0f0; }
    th { color: #555; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.78rem; }
    tbody tr:hover { background-color: #fff8f8; }
    .badge-red {
        background: #fde8e7;
        color: #c0392b;
        padding: 0.2rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 600;
    }
    .badge-orange {
        background: #fef3e2;
        color: #d35400;
        padding: 0.2rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>&#128179; Gastos</h1>
    <p>Control detallado de todos los egresos y gastos del mes.</p>
</div>

<div class="summary-bar">
    <div class="summary-card">
        <div class="label">Total Gastos</div>
        <div class="value">$14,850</div>
    </div>
    <div class="summary-card">
        <div class="label">Registros</div>
        <div class="value">6</div>
    </div>
    <div class="summary-card">
        <div class="label">Mayor Gasto</div>
        <div class="value">$7,500</div>
    </div>
</div>

<div class="expenses-table">
    <h2>Detalle de Gastos — Abril 2026</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Concepto</th>
                <th>Categoría</th>
                <th>Fecha</th>
                <th>Monto</th>
                <th>Prioridad</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Renta mensual</td>
                <td>Vivienda</td>
                <td>01/04/2026</td>
                <td><strong>$7,500</strong></td>
                <td><span class="badge-red">Alta</span></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Despensa</td>
                <td>Alimentación</td>
                <td>05/04/2026</td>
                <td><strong>$2,200</strong></td>
                <td><span class="badge-red">Alta</span></td>
            </tr>
            <tr>
                <td>3</td>
                <td>Servicios (luz, agua, internet)</td>
                <td>Servicios</td>
                <td>07/04/2026</td>
                <td><strong>$1,800</strong></td>
                <td><span class="badge-red">Alta</span></td>
            </tr>
            <tr>
                <td>4</td>
                <td>Transporte</td>
                <td>Movilidad</td>
                <td>12/04/2026</td>
                <td><strong>$850</strong></td>
                <td><span class="badge-orange">Media</span></td>
            </tr>
            <tr>
                <td>5</td>
                <td>Suscripciones digitales</td>
                <td>Entretenimiento</td>
                <td>15/04/2026</td>
                <td><strong>$350</strong></td>
                <td><span class="badge-orange">Media</span></td>
            </tr>
            <tr>
                <td>6</td>
                <td>Salida / ocio</td>
                <td>Personal</td>
                <td>20/04/2026</td>
                <td><strong>$2,150</strong></td>
                <td><span class="badge-orange">Media</span></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
