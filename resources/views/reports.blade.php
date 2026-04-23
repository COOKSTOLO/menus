@extends('layouts.app')

@section('title', 'Reportes')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #6c3483 0%, #9b59b6 100%);
        color: #fff;
        border-radius: 12px;
        padding: 2rem 2.5rem;
        margin-bottom: 2rem;
    }
    .page-header h1 { font-size: 2rem; margin-bottom: 0.4rem; }
    .page-header p { opacity: 0.85; }

    /* ── Balance Cards ── */
    .balance-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }
    .balance-card {
        background: #fff;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    }
    .balance-card .bc-label { font-size: 0.8rem; color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.4rem; }
    .balance-card .bc-value { font-size: 2rem; font-weight: 700; }
    .bc-income  .bc-value { color: #0f9b58; }
    .bc-expense .bc-value { color: #c0392b; }
    .bc-balance .bc-value { color: #1e3a5f; }
    .bc-rate    .bc-value { color: #9b59b6; }

    /* ── Progress Bar ── */
    .report-section {
        background: #fff;
        border-radius: 10px;
        padding: 1.75rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        margin-bottom: 1.5rem;
    }
    .report-section h2 { color: #1e3a5f; margin-bottom: 1.25rem; font-size: 1.1rem; }

    .bar-row { margin-bottom: 1rem; }
    .bar-row .bar-label {
        display: flex;
        justify-content: space-between;
        font-size: 0.88rem;
        margin-bottom: 0.35rem;
        color: #555;
    }
    .bar-track { background: #f0f0f0; border-radius: 20px; height: 12px; overflow: hidden; }
    .bar-fill  { height: 100%; border-radius: 20px; transition: width 0.4s; }
    .fill-green  { background: #1dbf73; }
    .fill-red    { background: #e74c3c; }
    .fill-yellow { background: #f39c12; }
    .fill-purple { background: #9b59b6; }

    /* ── Monthly summary table ── */
    table { width: 100%; border-collapse: collapse; }
    thead { background-color: #f8f9fa; }
    th, td { padding: 0.8rem 1.25rem; text-align: left; font-size: 0.88rem; border-bottom: 1px solid #f0f0f0; }
    th { color: #555; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.75rem; }
    .positive { color: #0f9b58; font-weight: 700; }
    .negative { color: #c0392b; font-weight: 700; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>&#128202; Reportes Financieros</h1>
    <p>Resumen y análisis del balance financiero del periodo actual.</p>
</div>

{{-- Balance Cards --}}
<div class="balance-grid">
    <div class="balance-card bc-income">
        <div class="bc-label">Total Ingresos</div>
        <div class="bc-value">$24,500</div>
    </div>
    <div class="balance-card bc-expense">
        <div class="bc-label">Total Gastos</div>
        <div class="bc-value">$14,850</div>
    </div>
    <div class="balance-card bc-balance">
        <div class="bc-label">Balance Neto</div>
        <div class="bc-value">$9,650</div>
    </div>
    <div class="balance-card bc-rate">
        <div class="bc-label">Tasa de Ahorro</div>
        <div class="bc-value">39%</div>
    </div>
</div>

{{-- Category Breakdown --}}
<div class="report-section">
    <h2>Distribución de Gastos por Categoría</h2>

    <div class="bar-row">
        <div class="bar-label"><span>Vivienda</span><span>$7,500 (50.5%)</span></div>
        <div class="bar-track"><div class="bar-fill fill-red" style="width:50.5%"></div></div>
    </div>
    <div class="bar-row">
        <div class="bar-label"><span>Alimentación</span><span>$2,200 (14.8%)</span></div>
        <div class="bar-track"><div class="bar-fill fill-yellow" style="width:14.8%"></div></div>
    </div>
    <div class="bar-row">
        <div class="bar-label"><span>Servicios</span><span>$1,800 (12.1%)</span></div>
        <div class="bar-track"><div class="bar-fill fill-purple" style="width:12.1%"></div></div>
    </div>
    <div class="bar-row">
        <div class="bar-label"><span>Personal / Ocio</span><span>$2,150 (14.5%)</span></div>
        <div class="bar-track"><div class="bar-fill fill-green" style="width:14.5%"></div></div>
    </div>
    <div class="bar-row">
        <div class="bar-label"><span>Transporte y Suscripciones</span><span>$1,200 (8.1%)</span></div>
        <div class="bar-track"><div class="bar-fill fill-red" style="width:8.1%"></div></div>
    </div>
</div>

{{-- Monthly History --}}
<div class="report-section">
    <h2>Historial Mensual 2026</h2>
    <table>
        <thead>
            <tr>
                <th>Mes</th>
                <th>Ingresos</th>
                <th>Gastos</th>
                <th>Balance</th>
                <th>Ahorro %</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Enero</td>
                <td>$22,000</td>
                <td>$15,200</td>
                <td class="positive">$6,800</td>
                <td>30.9%</td>
            </tr>
            <tr>
                <td>Febrero</td>
                <td>$21,500</td>
                <td>$14,100</td>
                <td class="positive">$7,400</td>
                <td>34.4%</td>
            </tr>
            <tr>
                <td>Marzo</td>
                <td>$20,000</td>
                <td>$20,800</td>
                <td class="negative">-$800</td>
                <td>-4.0%</td>
            </tr>
            <tr>
                <td><strong>Abril (actual)</strong></td>
                <td><strong>$24,500</strong></td>
                <td><strong>$14,850</strong></td>
                <td class="positive"><strong>$9,650</strong></td>
                <td><strong>39.4%</strong></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
