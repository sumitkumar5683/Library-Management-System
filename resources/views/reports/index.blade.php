@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
        <a href="{{ route('reports.borrowings') }}" class="card" style="text-decoration: none;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div
                    style="width: 64px; height: 64px; background: rgba(99, 102, 241, 0.2); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-exchange-alt" style="font-size: 1.75rem; color: var(--primary-light);"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 4px;">Borrowing Report</h3>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">View book borrowing statistics and history
                    </p>
                </div>
            </div>
        </a>

        <a href="{{ route('reports.members') }}" class="card" style="text-decoration: none;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div
                    style="width: 64px; height: 64px; background: rgba(16, 185, 129, 0.2); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-users" style="font-size: 1.75rem; color: var(--secondary);"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 4px;">Member Report</h3>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">View member statistics and activity</p>
                </div>
            </div>
        </a>

        <a href="{{ route('reports.books') }}" class="card" style="text-decoration: none;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div
                    style="width: 64px; height: 64px; background: rgba(59, 130, 246, 0.2); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-book" style="font-size: 1.75rem; color: var(--info);"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 4px;">Book Report</h3>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">View book inventory and popularity</p>
                </div>
            </div>
        </a>

        <a href="{{ route('reports.fines') }}" class="card" style="text-decoration: none;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div
                    style="width: 64px; height: 64px; background: rgba(245, 158, 11, 0.2); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-rupee-sign" style="font-size: 1.75rem; color: var(--warning);"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 4px;">Fine Report</h3>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">View fine collection and pending fines</p>
                </div>
            </div>
        </a>
    </div>
@endsection