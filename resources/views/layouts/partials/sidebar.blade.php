<!-- Sidebar -->
<div class="border-end" id="sidebar-wrapper" style="background-color: #176b87;">
    <div class="sidebar-heading-top">
        <div class="d-flex align-items-center">
            <div class="logo-circle-placeholder me-2"></div>
            <span class="text-white fw-bold">Perpustakaan<br>Nama Sekolah</span>
        </div>
    </div>
    <div class="list-group list-group-flush mt-3">
        <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action text-white {{ request()->routeIs('dashboard') ? 'sidebar-item-active' : '' }}">
            <i class="bi bi-list me-2"></i> Dashboard
        </a>
        <a href="#" class="list-group-item list-group-item-action text-white">
            <i class="bi bi-book me-2"></i> Book Management
        </a>
        {{-- This link will be active when we are on the users.create page --}}
        <a href="{{ route('users.create') }}" class="list-group-item list-group-item-action text-white {{ request()->routeIs('users.create') ? 'sidebar-item-active' : '' }}">
            <i class="bi bi-person me-2"></i> User Management
        </a>
        <!-- other links -->
    </div>
</div>

{{-- This little bit of CSS makes the active link styling work better --}}
<style>
    .sidebar-item-active {
        background-color: #e8ebf0 !important;
        color: #000 !important;
        border-left: 3px solid #000;
        font-weight: 500;
    }
</style>