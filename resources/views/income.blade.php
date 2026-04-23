@extends('layouts.app')

@section('title', 'Ingresos')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #0f9b58 0%, #1dbf73 100%);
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
        border-left: 5px solid #1dbf73;
    }
    .summary-card .label { font-size: 0.8rem; color: #888; text-transform: uppercase; letter-spacing: 1px; }
    .summary-card .value { font-size: 1.7rem; font-weight: 700; color: #0f9b58; margin-top: 0.25rem; }

    .income-table {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        overflow: hidden;
    }
    .income-table h2 {
        padding: 1.25rem 1.5rem;
        font-size: 1.1rem;
        color: #1e3a5f;
        border-bottom: 1px solid #eee;
    }
    table { width: 100%; border-collapse: collapse; }
    thead { background-color: #f8f9fa; }
    th, td { padding: 0.9rem 1.5rem; text-align: left; font-size: 0.9rem; border-bottom: 1px solid #f0f0f0; }
    th { color: #555; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.78rem; }
    tbody tr:hover { background-color: #f9fffe; }
    .badge-green {
        background: #d4f5e3;
        color: #0f9b58;
        padding: 0.2rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>&#128200; Ingresos</h1>
    <p>Registro de todas las entradas de dinero del mes actual.</p>
</div>

<div class="summary-bar">
    <div class="summary-card">
        <div class="label">Total Ingresos</div>
        <div class="value">$24,500</div>
    </div>
    <div class="summary-card">
        <div class="label">Registros</div>
        <div class="value">5</div>
    </div>
    <div class="summary-card">
        <div class="label">Promedio</div>
        <div class="value">$4,900</div>
    </div>
</div>

<div class="income-table">
    <h2>Detalle de Ingresos — Abril 2026</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Concepto</th>
                <th>Categoría</th>
                <th>Fecha</th>
                <th>Monto</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Salario mensual</td>
                <td>Empleo</td>
                <td>01/04/2026</td>
                <td><strong>$18,000</strong></td>
                <td><span class="badge-green">Confirmado</span></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Proyecto freelance</td>
                <td>Independiente</td>
                <td>08/04/2026</td>
                <td><strong>$3,500</strong></td>
                <td><span class="badge-green">Confirmado</span></td>
            </tr>
            <tr>
                <td>3</td>
                <td>Renta de inmueble</td>
                <td>Inversión</td>
                <td>10/04/2026</td>
                <td><strong>$2,000</strong></td>
                <td><span class="badge-green">Confirmado</span></td>
            </tr>
            <tr>
                <td>4</td>
                <td>Venta de artículos</td>
                <td>Ventas</td>
                <td>15/04/2026</td>
                <td><strong>$700</strong></td>
                <td><span class="badge-green">Confirmado</span></td>
            </tr>
            <tr>
                <td>5</td>
                <td>Intereses bancarios</td>
                <td>Inversión</td>
                <td>20/04/2026</td>
                <td><strong>$300</strong></td>
                <td><span class="badge-green">Confirmado</span></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
